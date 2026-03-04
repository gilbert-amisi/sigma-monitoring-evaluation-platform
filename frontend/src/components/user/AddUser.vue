<template>
  <q-card class="my-card">
    <q-card-section class="row bg-grey-1">
      <div class="text-h6">
        <q-item-label>New user registration</q-item-label>
      </div>
      <q-space></q-space>
      <q-btn flat round dense icon="close" v-close-popup></q-btn>
    </q-card-section>
    <q-separator />
    <q-card-section>
      <q-btn dense flat icon="notification_important" no-caps class="text-subtitle2 text-red">Note that your organization already has {{ currentnumber }} users out of its total of {{ maxnumber }}.  </q-btn>
    </q-card-section>
    <q-separator />
    <q-card-section>
      <q-form>
        <div class="row q-mb-sm">
          <q-input
            outlined
            :rules="[myRule]"
            v-model="name"
            ref="name"
            label="Username"
            class="col"
          >
          </q-input>
        </div>
        <div class="row q-mb-sm">
          <q-input
            type="email"
            outlined
            :rules="[myRule]"
            v-model="email"
            ref="email"
            label="E-mail"
            class="col"
          >
            <template v-slot:prepend>
              <q-icon name="email" class="cursor-pointer"> </q-icon>
            </template>
          </q-input>
        </div>
        <div class="row q-mb-sm">
          <q-input
            type="tel"
            outlined
            :rules="[myRule]"
            v-model="phone"
            ref="phone"
            label="Phone number"
            mask="+### ### ### ###"
            class="col"
          >
            <template v-slot:prepend>
              <q-icon name="phone" class="cursor-pointer"> </q-icon>
            </template>
          </q-input>
        </div>
        <div class="row q-mb-sm">
          <q-select
            :options="types" 
            outlined
            :rules="[myRule]"
            use-input
            use-chips
            @filter="filterFn"
            input-debounce="0"
            @new-value="createValue"
            v-model="type"
            ref="type"
            label="Type"
            class="col"
            emit-value
          >
          </q-select>
        </div>
        <div align="right">
          <q-btn
            icon="save"
            outline
            @click="addUser"
            label="Save"
            color="primary"
            type="submit"
          >
          </q-btn>
        </div>
      </q-form>
    </q-card-section>
  </q-card>
</template>
<script>

import axios from 'axios'
import vue from 'vue'
import mysession from 'vue-session'
vue.use(mysession)

const stringOptions = [
  'Head Office',
  'Country Director',
  'Meal Manager',
  'Program Manager',
  'Project Manager'
]
export default {
  data () {
    const addUser = () => {
      var frm = new FormData()
      frm.append('username', this.name)
      frm.append('type', this.type)
      frm.append('email', this.email)
      frm.append('phone', this.phone)
      frm.append('clientId', this.clientId)
      if (this.currentnumber < this.maxnumber) {
        if (this.$refs.name.value !== null && this.type !== null && this.email !== null && this.phone !== null) {
          axios.post(this.$urlServer + 'userControllers/addUser.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'User successfully registered',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              window.location.reload()
            })
          })
        } else {
          this.$q.dialog({
            title: 'Error',
            message: 'Fill all required fields please!',
            ok: {
              push: true
            },
            cancel: {
              color: 'negative'
            },
            persistent: true
          })
        }
      } else {
        this.$q.dialog({
          title: 'Error',
          message: 'Sorry, the number of users your organization has subscribed to has already been reached. Please contact IES Congo for the update.',
          ok: {
            push: true
          },
          cancel: {
            color: 'negative'
          },
          persistent: true
        })
      }
    }
    const types = stringOptions
    return {
      addUser,
      name: null,
      email: null,
      phone: null,
      type: null,
      types,
      maxnumber: null,
      currentnumber: null,
      clientId: this.$session.get(7)
    }
  },
  created () {
    this.checkUsersNumber()
  },
  methods: {
    myRule (val) {
      return new Promise((resolve, reject) => {
        setTimeout(() => {
          resolve(!!val || '* Required')
        }, 500)
      })
    },
    createValue (val, done) {
      if (val.length > 0) {
        if (!stringOptions.includes(val)) {
          stringOptions.push(val)
        }
        done(val, 'toggle')
      }
    },
    filterFn (val, update) {
      if (val === '') {
        update(() => {
          this.types = stringOptions
        })
        return
      }

      update(() => {
        const needle = val.toLowerCase()
        this.types = stringOptions.filter(v => v.toLowerCase().indexOf(needle) > -1)
      })
    },
    checkUsersNumber () {
      axios.get(this.$urlServer + 'userControllers/checkNumberOfUser.php', {
        params: {
            clientId: this.clientId
        }
        }).then((dataFront) => {
            this.maxnumber = dataFront.data[0].Maxnumber
            this.currentnumber = dataFront.data[0].Currentuser
        })
    },
  }
}
</script>
<style lang="sass" scoped>
.my-card
  width: 100%
  max-width: 500px,
</style>
