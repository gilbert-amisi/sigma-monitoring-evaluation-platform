<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label> Updating Cross-cutting Indicator</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="row q-mb-sm">
            <q-input outlined :rules="[myRule]" v-model="name"
              ref="name" label="Name of the indicator" class="col" 
            >
            </q-input>
          </div>
          
          <div class="row q-mb-sm">
            <q-select :options="types" outlined :rules="[myRule]" v-model="type" ref="type" label="Type of value"
              use-input use-chips input-debounce="0" @new-value="createType" @filter="filterFn"
              class="col" emit-value 
            >
            </q-select>
          </div>
          
          <div class="row q-mb-sm">
            <q-input v-if="type =='Percentage'" outlined :rules="[myRule]" v-model="baseline" type="number" 
              ref="baseline" label="Baseline value in %" class="col" prefix="%"
            >
            </q-input>
            <q-input v-if="type !='Percentage'" outlined :rules="[myRule]" v-model="target" type="number" 
              ref="target" label="Baseline value" class="col"  
            >
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-select :options="objectives" outlined :rules="[myRule]" v-model="objective" ref="objective" label="Objective (Purpose) for the indicator"
              use-input use-chips input-debounce="0"
              class="col" emit-value 
            >
            </q-select>
          </div>
          <div class="row q-mb-sm">
            <q-input v-if="type =='Percentage'" outlined :rules="[myRule]" v-model="target" type="number" 
              ref="target" label="Expected value (Target) in %" class="col" prefix="%"
            >
            </q-input>
            <q-input v-if="type !='Percentage'" outlined :rules="[myRule]" v-model="target" type="number" 
              ref="target" label="Expected value (Target)" class="col"  
            >
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-select :options="datasources" outlined :rules="[myRule]" v-model="datasource" ref="datasource" label="Sources of data"
              use-input use-chips input-debounce="0" @new-value="createSource" multiple
              class="col" emit-value 
            >
            </q-select>
          </div>
    
          <div align="right">
            <q-btn icon="save" outline @click="addIndicator"
              label="Save Indicator" color="primary"  type="submit" 
            >
            </q-btn>
          </div>
        </q-form>
      </q-card-section>
    </q-card>
  </template>

  <script>
  
  import axios from 'axios'
  const typeOptions = ['Percentage', 'Number', 'Text',]
  const sourcesOptions = ['Baseline', 'Midline', 'Endline', 'Routine activities']
  const objectiveOptions = ['Reduce', 'Increase']
  export default {
    props: ['idIndicator', 'nameIndicator', 'typeIndicator', 'purposeIndicator', 'targetIndicator', 'baselineIndicator'],
    data () {
      const addIndicator = () => {
        var frm = new FormData()
        frm.append('indicatorId', this.idIndicator)
        frm.append('name', this.name)
        frm.append('type', this.type)
        frm.append('purpose', this.objective)
        frm.append('target', this.target)
        frm.append('datasource', this.datasource)
        frm.append('baseline', this.baseline)
        if (this.name!== null && this.type !== null && this.baseline !== null && this.purpose !== null && this.target !== null) {
          axios.post(this.$urlServer + 'crossIndicatorControllers/updateCrossIndicator.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Cross-cutting Indicator successfully updated',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.$router.push('/crossindicator').reload()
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
      }
      const types = typeOptions
      const datasources = sourcesOptions
      const objectives = objectiveOptions
      return {
        addIndicator,
        name: this.nameIndicator,
        type: this.typeIndicator,
        objective: this.purposeIndicator,
        baseline: this.baselineIndicator,
        target: this.targetIndicator,
        datasource: null,
        types,
        datasources,
        objectives
      }
    },
    methods: {
      myRule (val) {
        return new Promise((resolve, reject) => {
          setTimeout(() => {
            resolve(!!val || '* Required')
          }, 500)
        })
      },
      createType (val, done) {
        if (val.length > 0) {
            if (!typeOptions.includes(val)) {
                typeOptions.push(val)
            }
            done(val, 'toggle')
        }
     },
     createSource (val, done) {
        if (val.length > 0) {
            if (!sourcesOptions.includes(val)) {
                sourcesOptions.push(val)
            }
            done(val, 'toggle')
        }
     },
     filterFn (val, update) {
      if (val === '') {
        update(() => {
          this.types = typeOptions
        })
        return
      }

      update(() => {
        const needle = val.toLowerCase()
        this.types = typeOptions.filter(v => v.toLowerCase().indexOf(needle) > -1)
      })
     }
    }
  }
  </script>
  <style lang="sass" scoped>
  .my-card
    width: 100%
    max-width: 700px
  </style>
  