<template>
    <q-page class="q-pa-sm" v-if="typeUser=='Meal Manager'">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-primary">CROSS-CUTTING INDICATORS </q-toolbar-title>
                <q-space />
                <q-btn outline dense label="Add new indicator" icon="library_add" color="primary" @click="showAddIndicator = true"></q-btn>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>
                    <q-table bordered separator="cell" title="Panel of Cross-cutting indicators"
                        :data="data"
                        :columns="columns"
                        row-key="name"
                        binary-state-sort
                        :filter="filter" 
                        >
                        <template v-slot:body="props">
                          <q-tr :props="props">
                                          
                            <q-td key="name" :props="props">
                              {{ props.row.name }}
                            </q-td>
                            <q-td key="Type" :props="props">
                              {{ props.row.Type }}
                            </q-td>
                            <q-td key="Baseline" :props="props">
                                {{ props.row.Baseline }}
                            </q-td>
                            <q-td key="Purpose" :props="props">
                              <div class="text-pre-wrap">{{ props.row.Purpose }}</div>
                            </q-td>
                            <q-td key="Target" :props="props">
                                {{ props.row.Target }}
                            </q-td>
                            <q-td key="Status" :props="props">
                                {{ props.row.Status }}
                            </q-td>
                            <q-td key="Action" :props="props">
                              <q-btn @click="assignIndicator(props.row.value, props.row.name, props.row.Target, props.row.Type)" side flat dense icon="share" color="purple" title="Share with implementation actors"></q-btn>
                              <q-btn @click="showreport(props.row.value, props.row.name, props.row.Target, props.row.Type)" flat dense icon="description" color="cyan-8" title="Show achievement reports"></q-btn>
                              <q-btn @click="closeCrossIndicator(props.row.value)" v-if="props.row.Status=='In progress'" flat dense icon="close" color="red" title="Close indicator"></q-btn>
                              <q-btn @click="enableCrossIndicator(props.row.value)" v-if="props.row.Status!='In progress'" flat dense icon="refresh" color="teal" title="Launch indicator"></q-btn>
                              <q-btn @click="editIndicator(props.row.value, props.row.name, props.row.Type, props.row.Purpose ,  props.row.Target, props.row.Baseline)" side flat dense icon="edit" color="primary" title="Edit indicator"></q-btn>
                              <q-btn @click="deleteCrossIndicator(props.row.value)" side flat dense icon="delete" color="negative" title="Delete indicator"></q-btn>
                            </q-td>   
                          </q-tr>
                        </template>
                        <template v-slot:top-right class="row items-start q-gutter-md">
                            <q-input filled dense debounce="500" v-model="filter" placeholder="Search" class="col">
                            <template v-slot:append>
                                <q-icon name="search" />
                            </template>
                            </q-input>
                        </template>

                    </q-table>
                    <q-dialog v-model="showAddIndicator" persistent>
                        <add-indicator :clientId="clientId"></add-indicator>
                    </q-dialog>
                    <q-dialog v-model="showEditIndicator" persistent>
                      <edit-indicator :idIndicator="idIndicator" :nameIndicator="nameIndicator" :targetIndicator="targetIndicator" :typeIndicator="typeIndicator" :purposeIndicator="purposeIndicator" :baselineIndicator="baselineIndicator"></edit-indicator>
                    </q-dialog>
                    <q-dialog v-model="showAssignIndicator" persistent>
                      <assign-indicator :idIndicator="idIndicator" :nameIndicator="nameIndicator" :targetIndicator="targetIndicator" :typeIndicator="typeIndicator"></assign-indicator>
                    </q-dialog>
                    <q-dialog v-model="showIndicatorReport" persistent>
                      <show-report :idIndicator="idIndicator" :nameIndicator="nameIndicator" :targetIndicator="targetIndicator" :typeIndicator="typeIndicator"></show-report>
                    </q-dialog>
                </q-page>
            </q-page-container>
        </q-layout>
    </q-page>
</template>

<script>

import vue from 'vue'
import axios from 'axios'
import mysession from 'vue-session'
vue.use(mysession)
const columns = [
        {
          name: 'name',
          required: true,
          label: 'Indicator',
          align: 'left',
          field: row => row.name,
          format: val => `${val}`,
          sortable: true
        },
        { name: 'Type', align: 'left', label: 'Type of value', field: 'Type', sortable: true },
        { name: 'Baseline', align: 'right', label: 'Baseline value', field: 'Baseline' },
        { name: 'Purpose', label: 'Purpose (Objective)', field: 'Purpose', sortable: true },
        { name: 'Target', label: 'Target (LOP)', field: 'Target', sortable: true },
        { name: 'Status', label: 'Status', field: 'Status', sortable: true },
        { name: 'Action', align: 'center', label: 'Action', field: 'Action' }
        
    ]
export default {
  data () {
    return {
        testimonials: [],
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3),
        clientId: this.$session.get(7),
        showAddIndicator: false,
        showAssignIndicator: false,
        showIndicatorReport: false,
        showEditIndicator: false,
        idIndicator: null,
        nameIndicator: null,
        targetIndicator: null,
        typeIndicator: null,
        purposeIndicator: null,
        targetIndicator: null,
        baselineIndicator: null,
        columns,
        data: [],
        filter: '',
    }
  },
  created () {
    this.listCrossIndicator()
  },
  methods: {
    listCrossIndicator () {
      axios.get(this.$urlServer + 'crossIndicatorControllers/listCrossIndicator.php', {
        params: {
          clientId: this.clientId
        }
      }).then((dataFront) => {
        this.data = dataFront.data
      })
    },
    assignIndicator (id, name, target, type) {
      this.idIndicator = id
      this.nameIndicator = name
      this.targetIndicator = target
      this.typeIndicator= type
      this.showAssignIndicator = true
    },
    showreport (id, name, target, type) {
      this.idIndicator = id
      this.nameIndicator = name
      this.targetIndicator = target
      this.typeIndicator= type
      this.showIndicatorReport = true
    },
    editIndicator (idIndicator, nameIndicator, typeIndicator, purposeIndicator, targetIndicator, baselineIndicator) {
      this.idIndicator = idIndicator
      this.nameIndicator = nameIndicator
      this.typeIndicator = typeIndicator
      this.purposeIndicator= purposeIndicator
      this.targetIndicator= targetIndicator
      this.baselineIndicator= baselineIndicator
      this.showEditIndicator = true
    },
    deleteCrossIndicator (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this cross-cutting indicator ? \n Note that this will delete all reports related' + id,
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'crossIndicatorControllers/deleteCrossIndicator.php', {
              params: {
                indicatorId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Cross-cutting indicator successfully deleted!',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listCrossIndicator()
            })
        })
    },
    closeCrossIndicator(id) {
      this.$q.dialog({
          title: 'Confirm Closing',
          message: 'Do you really want to close this cross-cutting indicator ?',
          ok: {
              push: true
          },
          cancel: {
              color: 'negative'
          },
          persistent: true
      }).onOk(() => {
          axios.get(this.$urlServer + 'crossIndicatorControllers/changeStatusCrossIndicator.php', {
          params: {
            indicatorId: id,
            status: 'Closed'
          }
              
          }).then((dataFront) => {
          this.$q.dialog({
              title: 'Notification',
              message: 'Cross-cutting indicator successfully closed !',
              ok: {
              push: true
              },
              persistent: true
          })
          this.listCrossIndicator()
          })
      })
    },
    enableCrossIndicator(id) {
      this.$q.dialog({
          title: 'Confirm Closing',
          message: 'Do you really want to close this cross-cutting indicator ?',
          ok: {
              push: true
          },
          cancel: {
              color: 'negative'
          },
          persistent: true
      }).onOk(() => {
          axios.get(this.$urlServer + 'crossIndicatorControllers/changeStatusCrossIndicator.php', {
          params: {
            indicatorId: id,
            status: 'In progress'
          }
              
          }).then((dataFront) => {
          this.$q.dialog({
              title: 'Notification',
              message: 'Cross-cutting indicator successfully enabled !',
              ok: {
              push: true
              },
              persistent: true
          })
          this.listCrossIndicator()
          })
      })
    },
  },

  components: {
    'add-indicator': require('components/crossindicator/AddCrossIndicator.vue').default,
    'assign-indicator': require('components/crossindicator/AssignCrossIndicator.vue').default,
    'show-report': require('components/crossindicator/ShowReport.vue').default,
    'edit-indicator': require('components/crossindicator/EditCrossIndicator.vue').default
  }
}
</script>

<style lang="sass" scoped>
</style>
