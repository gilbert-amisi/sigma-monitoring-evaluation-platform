<template>
  <q-page class="flex flex-center q-pa-sm">
    <q-card class="my-card" bordered style="width: 70%;">
      <q-item>
        <q-item-section avatar>
          <q-avatar rounded size="72px">
            <q-icon name="mail_lock" color="grey" size="72px"></q-icon>
          </q-avatar>
        </q-item-section>

        <q-item-section class="bg-grey-1" style="font-family: Georgia;">
          <q-item-label class="text-h5">Sign in</q-item-label>
          <q-item-label caption>
            For real-time monitoring of country portfolio, programs and projects performance
          </q-item-label>
        </q-item-section>
      </q-item>

      <q-separator />

      <q-card-section horizontal>
        <q-card-section class="text-center text-italic" style="font-family: Georgia;">
          <p> 
            SiGMA is a graphical and easy-to-use system designed for planning and tracking time, performance indicators and activity budgets. Secured and restricted to a certain number of authenticated users, SiGMA allows the monitoring of country portfolio, programs, projects and indicators performance (internal to the project and cross-cutting) at any time.
          </p>
          <p>
            It is also a system for capitalizing on lessons learned, innovations, element to improve, and success stories collected during projects implementation, and an online library and/or repository of evidences on activities and indicators achievement as well as other projects-related documents.
          </p>
          </q-card-section>

        <q-separator vertical />

        <q-card-section class="col-6">
          <q-form class="full-width">
            <div class="row q-mb-sm">
              <q-input filled v-model="email" ref="email" label="E-mail" class="col" :rules="[ myRule ]" clearable outlined>
                <template v-slot:prepend>
                  <q-icon name="email" class="cursor-pointer"></q-icon>
                </template>
              </q-input>
            </div>
            <div class="row q-mb-sm">
              <q-input filled v-model="password" label="Password" ref="password" class="col" :rules="[ myRule ]" outlined
                :type="isPwd ? 'password' : 'text'">
                <template v-slot:prepend>
                  <q-icon name="lock" class="cursor-pointer"></q-icon>
                </template>
                <template v-slot:append>
                <q-icon :name="isPwd ? 'visibility_off' : 'visibility'"
                  class="cursor-pointer" @click="isPwd = !isPwd"
                />
              </template>
              </q-input>
            </div>
            <div align="right" class="q-mb-sm">
              <q-btn @click="loginUser" icon="login" size="12px"
                label="Login" color="primary" type="submit" outline dense no-wrap class="col q-px-md q-py-xs">
              </q-btn>
            </div>
          </q-form>
        </q-card-section>
      </q-card-section>
      <q-separator vertical />
      <q-card-section class="bg-grey-1">
        <div class="text-subtitle2 text-center">
            <a href="https://dmlcongo.com" exact>Designed by IES & DML Congo</a>
          </div>
        </q-card-section>
    </q-card>
  </q-page>
</template>
<script>
import axios from 'axios'
import vue from 'vue'
import mysession from 'vue-session'
vue.use(mysession)
export default {
  name: 'PageIndex',
  data () {
    return {
      email: '',
      password: '',
      isPwd: true
    }
  },
  methods: {
    myRule (val) {
      return new Promise((resolve, reject) => {
        setTimeout(() => {
          resolve(!!val || '* Required')
        }, 1000)
      })
    },
    loginUser () {
      axios.get(this.$urlServer + 'loginControllers/login.php', {
        params: {
          email: this.$refs.email.value,
          password: this.$refs.password.value
        }
      }).then((res) => {
        this.$session.set(1, res.data[0].idUser)
        this.$session.set(2, res.data[0].nomUser)
        this.$session.set(3, res.data[0].catUser)
        this.$session.set(4, res.data[0].email)
        this.$session.set(5, res.data[0].telephone)
        this.$session.set(6, res.data[0].photoPro)
        this.$session.set(7, res.data[0].Clientid)
        this.$session.set(8, res.data[0].Logo)
        window.location.reload()
      })
    }
  }
}
</script>
