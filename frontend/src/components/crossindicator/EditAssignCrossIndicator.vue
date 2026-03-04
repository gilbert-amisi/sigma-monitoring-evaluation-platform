<template>
    <q-card class="my-card">
      <q-card-section>
        <div class="row bg-grey-1">
          <q-item-label class="text-h6"> Updating indicator assigment</q-item-label>
          <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
        </div>
        
        <q-list flat bordered separator>
            <q-item>
                <q-item-section avatar>
                    <q-avatar style="width: 40px; height: 100%" :ratio="1" class="rounded-borders" square color="light-blue" text-color="white">KPI</q-avatar>
                </q-item-section>
                <q-item-section class="text-subtitle2">{{ nameIndicator }} (Target : {{ typeIndicator }} {{ targetIndicator }})</q-item-section>
            </q-item>
        </q-list>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="row items-start q-gutter-md">
            <div class="col">
                <div class="row q-mb-sm">
                    <q-select :options="implementors" outlined :rules="[myRule]" v-model="performerId" 
                        label="Implementation actor" class="col" emit-value ref="performerId"
                    >
                    </q-select>
                </div>
                <div class="row q-mb-sm">
                    <q-select :options="projects" outlined :rules="[myRule]" v-model="projectId" 
                        label="Choose project" class="col" emit-value ref="projectId"
                    >
                    </q-select>
                </div>

                <div class="row q-mb-sm">
                    <q-input outlined aria-required="required" ref="start" mask="####-##-##" v-model="start" label="Start date" :rules="[ myRule ]" class="col">
                        <template v-slot:append>
                            <q-icon name="event" class="cursor-pointer">
                            <q-popup-proxy ref="qDateProxy">
                                <q-date v-model="start" mask="YYYY-MM-DD"></q-date>
                            </q-popup-proxy>
                            </q-icon>
                        </template>
                    </q-input>
                </div>
                <div class="row q-mb-sm">
                    <q-input outlined aria-required="required" ref="end" mask="####-##-##" v-model="end" label="End date" :rules="[ myRule ]" class="col">
                    <template v-slot:append>
                        <q-icon name="event" class="cursor-pointer">
                        <q-popup-proxy ref="qDateProxy">
                            <q-date v-model="end" mask="YYYY-MM-DD"></q-date>
                        </q-popup-proxy>
                        </q-icon>
                    </template>
                    </q-input>
                </div>
                <div class="row q-mb-sm">
                    <q-input outlined :rules="[myRule]" v-model="target" type="number" ref="targetexpected" label="Expected target" class="col" 
                    >
                    </q-input>
                </div>
            </div>

            
          <div class="col">   
            <div class="row q-mb-sm">
                <q-editor v-model="instruction" ref="instruction" min-height="22.5rem" class="col" placeholder="Give instructions" />
            </div>
          </div> 
        </div>
          <div align="right">
              <q-btn icon="save" outline @click="addAssignment" label="Save Assignment" color="primary" type="submit" />   
          </div>
        </q-form>
      </q-card-section>
      
    </q-card>
  </template>

  <script>

  import vue from 'vue'
  import axios from 'axios'
  import mysession from 'vue-session'
  vue.use(mysession)

  export default {
    props: ['idAssignment', 'idIndicator', 'nameIndicator', 'StartAss', 'EndAss', 'targetAss', 'instructionAss'],
    data () {
      const addAssignment = () => {
        var frm = new FormData()
        frm.append('assignId', this.idAssignment)
        frm.append('projectId', this.projectId)
        frm.append('performerId', this.performerId)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('target', this.target)
        frm.append('instruction', this.instruction)
        if (this.projectId !== null && this.performerId !== null && this.start !== null && this.end !== null && this.target !== null && this.start <= this.end) {
          axios.post(this.$urlServer + 'assignCrossIndicatorControllers/updateAssignCrossIndicator.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Indicator assignment successfully updated',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            })
          })
        } else {
          this.$q.dialog({
            title: 'Error',
            message: 'Please fill all reauired fileds!',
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
      return {
        addAssignment,
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3),
        clientId: this.$session.get(7),
        projectId: null,
        performerId: null,
        start: this.StartAss,
        end: this.EndAss,
        target: this.targetAss,
        instruction: this.instructionAss,
        projects: [],
        implementors: [],
        provinces: [],
        healthzones: [],
        territories: [],
        showEditAssign: false
      }
    },
    created () {
        this.listImplementors()
        this.listProjects()
    },
    methods: {
      myRule (val) {
        return new Promise((resolve, reject) => {
          setTimeout(() => {
            resolve(!!val || '* Required')
          }, 500)
        })
      },
      listProjects () {
        axios.get(this.$urlServer + 'projectControllers/listProjectByClient.php', {
          params: {
              clientId: this.clientId
          }
          }).then((dataFront) => {
              this.projects = dataFront.data
          })
      },
      listImplementors () {
        axios.get(this.$urlServer + 'performerControllers/listPerformerByClient.php', {
          params: {
              clientId: this.clientId
          }
        }).then((dataFront) => {
            this.implementors = dataFront.data
        })
      }
    },
    
    components: {
      'update-assignment': require('components/indicator/UpdateAssignment.vue').default
    }
  }
</script>

<style lang="sass" scoped>
.my-card
  width: 100%
  max-width: 1000px,
</style>
  