<template>
    <q-card class="my-card">
      <q-card-section>
        <div class="row bg-grey-1">
          <q-item-label class="text-h6"> Assigning indicator to implementation actor</q-item-label>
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
                    <q-input outlined :rules="[myRule]" v-model="targetexpected" type="number" ref="targetexpected" label="Expected target" class="col" 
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
      <q-separator />
      <q-card-section class="bg-grey-2">
            
        <q-markup-table flat bordered separator="cell">
            <thead class="bg-grey-1">
                <tr>
                    <th colspan="9">
                      <div class="text-h5 q-ml-md">List of assignments made for this indicator</div>
                    </th>
                </tr>
                <tr>
                    <th class="text-left">Implementation staff</th>
                    <th class="text-left">Project</th>
                    <th class="text-right">Stat date</th>
                    <th class="text-right">End date</th>
                    <th class="text-right">Expected target</th>
                    <th class="text-left">Instruction</th>
                    <th class="text-center">Actions</th>    
                </tr>
            </thead>
            <tbody>
                <tr v-for="assignment in assignments" :key="assignment.value" :title="assignment.Instruction">
                    
                    <td class="text-left">{{ assignment.Performer }}</td>
                    <td class="text-left">{{ assignment.Project }}</td>
                    <td class="text-right">{{ assignment.Start }}</td>
                    <td class="text-right">{{ assignment.End }}</td>
                    <td class="text-right">{{ assignment.Target }}</td>
                    <td class="text-left">
                      <q-btn-dropdown flat dense no-caps label="Show instructions">
                        <q-list separator bordered>
                            <q-item clickable v-close-popup>
                            <q-item-section>
                                <q-item-label class="q-pa-md" v-html="assignment.Instruction"></q-item-label>
                            </q-item-section>
                            </q-item>
                        </q-list>
                      </q-btn-dropdown>
                    
                    </td>
                    
                    <td class="text-center">
                        <q-btn @click="updateAssignIndicator(assignment.value, assignment.Start, assignment.End, assignment.Target, assignment.Instruction)" flat dense icon="edit" color="primary" title="Edit this assignment"></q-btn>
                        <q-btn @click="deleteAssignment(assignment.value)" side flat dense icon="delete" color="negative" title="Delete this assignment"></q-btn>
                    </td>
                </tr>
                <q-separator></q-separator>
                </tbody>
                
        </q-markup-table>
        <q-dialog v-model="showEditAssign" persistent>
          <update-assignment :idAssignment="idAssignment" :StartAss="startAssign" :EndAss="endAssign" :targetAss="targetAssign" :instructionAss="instructionAssign" :nameIndicator="nameIndicator"></update-assignment>
        </q-dialog>
    </q-card-section>
    </q-card>
  </template>

  <script>
  const typeptions = ['Territory', 'Health zone']

  import vue from 'vue'
  import axios from 'axios'
  import mysession from 'vue-session'
  vue.use(mysession)

  export default {
    props: ['idIndicator', 'nameIndicator', 'targetIndicator', 'typeIndicator'],
    data () {
      const addAssignment = () => {
        var frm = new FormData()
        frm.append('projectId', this.projectId)
        frm.append('indicatorId', this.idIndicator)
        frm.append('performerId', this.performerId)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('target', this.targetexpected)
        frm.append('instruction', this.instruction)
        if (this.projectId !== null && this.performerId !== null && this.start !== null && this.end !== null && this.target !== null && this.start <= this.end) {
          axios.post(this.$urlServer + 'assignCrossIndicatorControllers/addAssignCrossIndicator.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Indicator successfully shared',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.listAssignments()
            })
          })
        } else {
          this.$q.dialog({
            title: 'Error',
            message: 'Please check the value of expected target!',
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
      const areas = typeptions
      return {
        addAssignment,
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3),
        clientId: this.$session.get(7),
        projectId: null,
        performerId: null,
        provinceId: null,
        areatype: null,
        area: null,
        start: null,
        end: null,
        targetexpected: null,
        instruction: null,
        projects: [],
        implementors: [],
        provinces: [],
        healthzones: [],
        territories: [],
        assignments: [],
        areas,
        showEditAssign: false,
        idAssignment: null,
        startAssign: null,
        endAssign: null,
        targetAssign: null,
        instructionAssign: null

      }
    },
    created () {
        this.listImplementors()
        this.listAssignments()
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
      listAssignments () {
        axios.get(this.$urlServer + 'assignCrossIndicatorControllers/listAssignCrossIndicator.php', {
          params: {
            indicatorId: this.idIndicator
          }
        }).then((dataFront) => {
            this.assignments = dataFront.data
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
      },
      updateAssignIndicator (id, start, end, target, instruction) {
        this.idAssignment = id
        this.startAssign = start
        this.endAssign = end
        this.targetAssign = target
        this.instructionAssign = instruction
        this.showEditAssign = true
      },
      deleteAssignment (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this assignment ? \n Not that assignment deletion includes deletion of all reports related',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'assignCrossIndicatorControllers/deleteAssignCrossIndicator.php', {
              params: {
                assignId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Assignment successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listAssignments()
            })
        })
      }
    },
    
    components: {
      'update-assignment': require('components/crossindicator/EditAssignCrossIndicator.vue').default
    }
  }
</script>

<style lang="sass" scoped>
.my-card
  width: 100%
  max-width: 1200px,
</style>
  