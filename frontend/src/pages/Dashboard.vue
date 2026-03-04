<template>
  <div class="q-pa-md" v-if="typeUser=='Program Manager' || typeUser=='Meal Manager' || typeUser=='Project Manager' || typeUser=='Country Director'">
    <q-layout view="hHh Lpr lff" container style="height: 850px" class="shadow-2 rounded-borders">
      <q-header elevated class="bg-grey-3">
        <q-toolbar>
          <q-btn size="20px" flat @click="drawer = !drawer" round dense icon="dashboard" color="primary" />
          <q-toolbar-title class="text-cyan-10" style="font-family: Gill Sans MT; font-size: 30px;">Dashboard</q-toolbar-title>
          <q-space />
          <q-tabs v-model="tab" shrink inline-label>
            <q-tab name="summary" label="Summary" icon="widgets" class="text-teal"/>
            <q-tab name="activities" label="Activities & Budget" icon="share" class="text-negative"/>
            <q-tab name="indicators" label="Indicators" icon="flag" class="text-accent" />
          </q-tabs>
        </q-toolbar>
      </q-header>

      <q-footer elevated class="bg-grey-3">
        <q-toolbar>
          <q-toolbar-title header class="text-h6 text-center text-cyan-10" style="font-family: Gill Sans MT">Powered by IES & DML</q-toolbar-title>
        </q-toolbar>
      </q-footer>

      <q-drawer
        v-model="drawer"
        :width="250"
        :breakpoint="500"
        show-if-above
        bordered
        content-class="bg-grey-3"
        style="font-size: 16px;"
      >
        <q-scroll-area class="fit">
          <q-list separator>
            <q-item-label header class="text-subtitle2">Select Program & Project</q-item-label>
            <q-expansion-item v-if="typeUser=='Program Manager' || typeUser=='Meal Manager' || typeUser=='Country Director'" v-for="pg in programs" :key="pg.value"
              :label="pg.label" class="q-px-sm" group="somegroup" :title="pg.Title" header-class="text-purple" @click="listprojects(pg.value)"
            >
              <q-item exact clickable>
                <q-item-section>
                  <q-option-group
                    :options="projects"
                    type="radio"
                    name="group"
                    ref="group"
                    color="red"
                    v-model="group"
                    @mousemove="showDashboard"
                    value=""
                    />
                </q-item-section>
              </q-item>
            </q-expansion-item>

            <q-expansion-item group="somegroup" :title="pg.Title" header-class="text-purple" v-if="typeUser=='Project Manager'" v-for="pg in programs" :key="pg.value"
              :label="pg.label" class="q-px-sm" @click="listprojectsByManager(pg.value, userId)"
            >
              <q-item exact clickable>
                <q-item-section>
                  <q-option-group
                    :options="projectsByManagers"
                    type="radio"
                    name="group"
                    ref="group"
                    color="red"
                    v-model="group"
                    @mousemove="showDashboard"
                    value=""
                    />
                </q-item-section>
              </q-item>
            </q-expansion-item>
            <q-separator />

          </q-list>
        </q-scroll-area>
      </q-drawer>

      <q-page-container>
        <q-page>
          <q-tab-panels v-model="tab" animated>

            <q-tab-panel name="summary">

              <q-card class="my-card" flat bordered>
                <q-item>
                  <q-item-section>
                    <q-item-label class="text-bold" style="font-size: x-large; font-family: Gill Sans MT;" header>
                      SUMMARY OF PROJECT PERFORMANCE
                    </q-item-label>
                  </q-item-section>
                  <q-item-section side>
                  </q-item-section>

                </q-item>

                <q-separator />

                <q-card-section horizontal>
                    <q-card-section class="col-7">
                      <q-list class="full-width" bordered separator>
                        <q-item clickable v-ripple>
                          <q-item-label class="text-h6">Project Achievement Summary</q-item-label>
                        </q-item>

                        <q-item clickable v-ripple>
                          <apexchart responsive type="bar" height="350" width="600" :options="chartOptions2" :series="series2"></apexchart>
                          
                        </q-item>
                      </q-list>
                    </q-card-section>

                    <q-separator vertical />

                    <q-card-section class="col-5">
                      <q-list class="full-width" bordered separator>
                        <q-item clickable v-ripple>
                          <q-item-label class="text-h6">Project Testimonials Summary</q-item-label>
                        </q-item>

                        <q-item clickable v-ripple>

                          <apexchart width="100%" height="350" type="bar" :options="optionsTestimony" :series="seriesTestimony"></apexchart>
                  
                        </q-item>
                      </q-list>  
                    </q-card-section>
                </q-card-section>

                <q-separator />

                <q-card-actions>
                    <q-btn flat dense icon="event" :label="new Date().toLocaleDateString()" />
                    <q-space />
                    <q-btn flat dense color="primary" class="text-overline">
                      © IES SIGMA System
                    </q-btn>
                </q-card-actions>
              </q-card>

            </q-tab-panel>

            <q-tab-panel name="activities">

              <q-card class="my-card" flat bordered>
                <q-item>
                  <q-item-section>
                    <q-item-label class="text-bold" style="font-size: x-large; font-family: Gill Sans MT;" header>
                      ACTIVITIES & BUDGET PERFORMANCE
                    </q-item-label>
                  </q-item-section>
                  <q-item-section side>
                    <div class="col-auto">
                      <q-btn v-if="group!=null" color="primary" @click="exportActivity(group)" dense icon="download" label="Download table of activities">
                      </q-btn>
                    </div>
                  </q-item-section>

                </q-item>
                <q-separator />

                <q-card-section>
                  <div>
                  <div class="flex flex-center items-start q-gutter-md">
                    
                    <q-responsive :ratio="10/3" class="col"> 
                      <q-card class="rounded-borders bg-green-10 text-white q-pa-sm flex">
                        <div class="text-subtitle2">
                          {{Activityclosed}}
                        </div>
                        <q-space></q-space>
                        <div>
                          <q-icon name="done" color="white" size="20px"></q-icon>
                        </div>
                        <q-linear-progress size="5px" :value="Pourcentageclosed/100" color="grey-5">
                      </q-linear-progress>
                        <div>
                          Activities achieved
                        </div>
                        <q-space></q-space>
                        <div>
                          {{Pourcentageclosed}}%
                        </div>
                      </q-card>
                    </q-responsive>

                    <q-responsive :ratio="10/3" class="col">
                      <div class="rounded-borders text-white q-pa-sm flex" style="background: radial-gradient(circle, #35a2ff 0%, #014a88 100%)">
                        <div class="text-subtitle2">
                          {{Activityinprogress}}
                        </div>
                        <q-space></q-space>
                        <div>
                          <q-spinner-dots size="20px" color="white" />
                        </div>
                        <q-linear-progress size="5px" :value="Pourcentageinprogress/100" color="grey-5">
                      </q-linear-progress>
                        <div>
                          Activities in Progress
                        </div>
                        <q-space></q-space>
                        <div>
                          {{Pourcentageinprogress}}%
                        </div>
                      </div>
                    </q-responsive>
                    <q-responsive :ratio="10/3" class="col">
                      <div class="rounded-borders text-white q-pa-sm flex" style="background: radial-gradient(circle, #c5d8e8 0%, #6b2323 100%)">
                        <div class="text-subtitle2">
                          {{Activitylate}}
                        </div>
                        <q-space></q-space>
                        <div>
                          <q-spinner-rings color="grey-3" size="20px" />
                        </div>
                        <q-linear-progress size="5px" :value="Pourcentagelate/100" color="grey-5">
                      </q-linear-progress>
                        <div>
                          Late activities
                        </div>
                        <q-space></q-space>
                        <div>
                          {{Pourcentagelate}}%
                        </div>
                      </div>
                    </q-responsive>
                    <q-responsive :ratio="10/3" class="col">
                      <div class="rounded-borders bg-accent text-white q-pa-sm flex">
                        <div class="text-subtitle2">
                          {{Totalactivity}}
                        </div>
                        <q-space></q-space>
                        <div>
                          <q-icon color="grey-3" size="20px" name="add" />
                        </div>
                        <q-linear-progress size="5px" :value="Pourcentagetotal/100" color="grey-5">
                      </q-linear-progress>
                        <div>
                          Total of activities
                        </div>
                        <q-space></q-space>
                        <div>
                          {{Pourcentagetotal}}%
                        </div>
                      </div>
                    </q-responsive>
                  </div>
                  </div>

                </q-card-section>

                <q-separator />

                <q-card-section horizontal>
                    <q-card-section class="col-7">
                      <q-list class="full-width" bordered separator>
                        <q-item clickable v-ripple>
                          <q-item-label class="text-h6">Budget consumption per phase</q-item-label>
                        </q-item>

                        <q-item clickable v-ripple>

                          <apexchart width="600" height="350" type="bar" :options="options1" :series="seriesmulti"></apexchart>
                  
                        </q-item>
                      </q-list> 
                    </q-card-section>

                    <q-separator vertical />

                    <q-card-section class="col-5">
                      <q-list class="full-width" bordered separator>
                        <q-item clickable v-ripple>
                          <q-item-label class="text-h6">Activities implementation per phase</q-item-label>
                        </q-item>

                        <q-item clickable v-ripple>
                          <apexchart width="400" height="350" type="bar" :options="optionsAssignment" :series="seriesAssignment"></apexchart>
                          
                        </q-item>
                      </q-list>

                       
                    </q-card-section>
                </q-card-section>

                <q-separator />

                <q-card-actions>
                    <q-btn flat dense icon="event" :label="new Date().toLocaleDateString()" />
                    <q-space />
                    <q-btn flat dense color="primary"  class="text-overline">
                      © IES SIGMA System
                    </q-btn>
                </q-card-actions>
              </q-card>
            </q-tab-panel>

            <q-tab-panel name="indicators">
              <q-card class="my-card" flat bordered>
                <div class="row">
                  <div class="text-h5 q-pa-sm">Indicators performance</div>
                  <q-space />
                  <q-option-group align="right" class="q-pa-sm"
                    v-model="typeInd"
                    inline
                    :options="[
                      { label: 'PROJECT INDICATORS', value: 'In-Project', color: 'green' },
                      { label: 'CROSS-CUTTING INDICATORS', value: 'Cross-cutting' }
                    ]"
                  />
                </div>
                <q-separator />
                <q-tab-panels v-model="typeInd" animated class="shadow-2 rounded-borders">
                    <q-tab-panel name="In-Project">
                      <q-table flat bordered grid-header separator="cell" title="Project-related Indicators" color="primary"
                        :grid="$q.screen.xs" :data="data"
                        :columns="columns" row-key="name"
                        binary-state-sort
                        :filter="filter" selection="single"
                        :selected.sync="selected1"
                      >
                      <template v-slot:top-right class="row items-start q-gutter-md">
                          <q-input filled dense debounce="500" v-model="filter" placeholder="Search" class="col">
                          <template v-slot:append>
                              <q-icon name="search" />
                          </template>
                          </q-input>
                          <q-btn
                          color="primary"
                          icon-right="archive"
                          label="Export to csv"
                          no-caps
                          @click="exportTable"
                        />
                      </template>
                      </q-table>
                      <div align="center" v-if="selected1.length !== 0">
                       {{ this.performerContribution()}}                       
                        <apexchart width="400" height="350" type="donut" :options="chartOptionsInd1" :series="seriesInd1"></apexchart>

                      </div>
                    </q-tab-panel>

                    <q-tab-panel name="Cross-cutting">
                      <q-table flat bordered grid-header separator="cell" title="Cross-cutting Indicators" color="primary"
                        :grid="$q.screen.xs" :data="crossdata"
                        :columns="columns" row-key="name"
                        binary-state-sort
                        :filter="filter" selection="single"
                        :selected.sync="selected"
                      >
                        <template v-slot:top-right class="row items-start q-gutter-md">
                          <q-input filled dense debounce="500" v-model="filter" placeholder="Search" class="col">
                            <template v-slot:append>
                                <q-icon name="search" />
                            </template>
                          </q-input>
                          <q-btn
                            color="primary"
                            icon-right="archive"
                            label="Export to csv"
                            no-caps
                            @click="exportCrossTable"
                          />
                       </template>
                      </q-table>
                      <div align="center" v-if="selected.length !== 0">
                       {{ this.projectContribution()}}                       
                        <apexchart width="400" height="350" type="donut" :options="chartOptionsInd" :series="seriesInd"></apexchart>

                      </div>
                      
                    </q-tab-panel>

                </q-tab-panels>
                <q-separator />
                
              </q-card>
            </q-tab-panel>
          </q-tab-panels>
          <q-dialog v-model="showExport" persistent>
              <export-csv :projectId="projectId"></export-csv>
          </q-dialog>
        </q-page>
      </q-page-container>
    </q-layout>
  </div>
</template>

<script>
import axios from 'axios'
import { exportFile } from 'quasar'
import Vue from 'vue'
import VueApexCharts from 'vue-apexcharts'
import mysession from 'vue-session'
Vue.use(mysession)

Vue.component('apexchart', VueApexCharts)

function wrapCsvValue (val, formatFn) {
  let formatted = formatFn !== void 0
    ? formatFn(val)
    : val

  formatted = formatted === void 0 || formatted === null
    ? ''
    : String(formatted)

  formatted = formatted.split('"').join('""')
  /**
   * Excel accepts \n and \r in strings, but some other CSV parsers do not
   * Uncomment the next two lines to escape new lines
   */
  // .split('\n').join('\\n')
  // .split('\r').join('\\r')

  return `"${formatted}"`
}

export default {
  data () {
    return {
      drawer: true,
      userId: this.$session.get(1),
      username: this.$session.get(2),
      typeUser: this.$session.get(3),
      clientId: this.$session.get(7),
      tab: 'summary',
      group: null,
      typeInd: 'In-Project',
      selected1: [],
      selected: [],
      filter: '',
      programs: [],
      projects: [],
      projectsByManagers: [],
      activities: [],
      seriesTestimony: [],
      optionsTestimony: [],
      showExport: false,
      Activityclosed: null,
      Pourcentageclosed: null,
      Activityinprogress: null,
      Pourcentageinprogress: null,
      Pourcentageinprogress: null,
      Activitylate: null,
      Pourcentagelate: null,
      Totalactivity: null,
      Pourcentagetotal: null,

      series2: [],
      chartOptions2: {
        chart: {
          type: 'bar',
          height: 380
        },
        plotOptions: {
          bar: {
            barHeight: '100%',
            distributed: true,
            horizontal: true,
            dataLabels: {
              position: 'bottom'
            },
          }
        },
        colors: ['#2d4d1f', '#752975cc', '#ba1616', '#1091b5'
        ],
        dataLabels: {
          enabled: true,
          textAnchor: 'start',
          style: {
            colors: ['#fff']
          },
          // formatter: function (val, opt) {
          //   return opt.w.globals.labels[opt.dataPointIndex] + ":  " + val
          // },
          offsetX: 0,
          dropShadow: {
            enabled: true
          }
        },
        stroke: {
          width: 1,
          colors: ['#fff']
        },
        xaxis: {
          categories: ['Activities achieved (%)', 'Indicators achieved (%)', 'Budget consumed (%)', 'Time consumed (%)'
          ],
        },
        yaxis: {
          labels: {
            show: true
          }
        },
        tooltip: {
          theme: 'dark',
          x: {
            show: false
          },
          y: {
            title: {
              formatter: function () {
                return ''
              }
            }
          }
        }
      },

      seriesmulti: [],
      options1: {},

      seriesAssignment: [],
      optionsAssignment: {},

      columns: [
        {
          name: 'Indicator',
          required: true,
          label: 'Indicator',
          align: 'left',
          field: row => row.name,
          sortable: true
        },
        { name: 'Baseline', align: 'left', label: 'Baseline', field: 'Baseline', sortable: true },
        { name: 'Purpose', align: 'left', label: 'Purpose (Objective)', field: 'Purpose', sortable: true },
        { name: 'Target', label: 'Target (LOP)', field: 'Target', sortable: true },
        { name: 'Achieved', label: 'Achieved (#)', field: 'Achieved', sortable: true },
        { name: 'Performance', label: 'Performance rate (%)', field: 'Performance', sortable: true },
        { name: 'Ecart', label: 'Ecart', field: 'Ecart', sortable: true },
        { name: 'Comment', label: 'Comment', field: 'Comment', sortable: true }
      ],

      data: [],
      crossdata: [],
      seriesInd: [],
      labelsInd: [],
      seriesInd1: [],
      labelsInd1: [],
      chartOptionsInd: {
        chart: {
          width: 380,
          type: 'donut',
        },
        plotOptions: {
              pie: {
                donut: {
                  labels: {
                    show: true,
                    total: {
                      showAlways: true,
                      show: true
                    }
                  }
                }
              }
        },
        labels: [],
        dataLabels: {
          dropShadow: {
            blur: 3,
            opacity: 0.8
          }
        },
        legend: {
          formatter: function(val, opts) {
            return val + " : " + opts.w.globals.series[opts.seriesIndex]
          }
        },
        title: {
          text: 'Projects contribution to the selected indicator'
        },
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
      },
      chartOptionsInd1: {
        chart: {
          width: 380,
          type: 'donut',
        },
        plotOptions: {
              pie: {
                donut: {
                  labels: {
                    show: true,
                    total: {
                      showAlways: true,
                      show: true
                    }
                  }
                }
              }
        },
        labels: [],
        dataLabels: {
          dropShadow: {
            blur: 3,
            opacity: 0.8
          }
        },
        legend: {
          formatter: function(val, opts) {
            return val + " : " + opts.w.globals.series[opts.seriesIndex]
          }
        },
        title: {
          text: 'Staff contribution to the selected indicator'
        },
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
      }
    }
  },
  created () {
    this.listPrograms()
    this.dashCrossIndicator()
    this.$q.loading.show({
      backgroundColor: 'purple-1',
      delay: 0
    })
    setTimeout(() => {
      this.$q.loading.hide()
    }, 1300)
  },
  methods: {
    projectContribution () {
      axios.get(this.$urlServer + 'dashboardControllers/performencyByProject.php', {
        params: {
          indicatorId: this.selected[0].ID
        }
      }).then((dataFront) => {
        this.seriesInd = dataFront.data[0].donnees
        this.chartOptionsInd.labels = dataFront.data[0].entete
      })
    },
    performerContribution () {
      axios.get(this.$urlServer + 'dashboardControllers/performencyByPerformer.php', {
        params: {
          indicatorId: this.selected1[0].IDIndicator
        }
      }).then((dataFront) => {
        this.seriesInd1 = dataFront.data[0].donnees
        this.chartOptionsInd1.labels = dataFront.data[0].entete
      })
    },
    listPrograms () {
      axios.get(this.$urlServer + 'programControllers/listProgram.php', {
        params: {
           clientId: this.clientId
        }
      }).then((dataFront) => {
        this.programs = dataFront.data
      })
    },
    listprojects (idProgram) {
      axios.get(this.$urlServer + 'projectControllers/listProject.php', {
        params: {
            idProgram: idProgram
        }
      }).then((dataFront) => {
        this.projects = dataFront.data
      })
    },
    listprojectsByManager (idProgram, userId) {
      axios.get(this.$urlServer + 'projectControllers/listProjectForManager.php', {
        params: {
          idProgram: idProgram,
          userId: userId
        }
      }).then((dataFront) => {
        this.projectsByManagers = dataFront.data
      })
    },
    listTestimony () {
      axios.get(this.$urlServer + 'dashboardControllers/testimonyDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.seriesTestimony = dataFront.data[0].series
        this.optionsTestimony = dataFront.data[0].chartOptions
      })
    },
    summarizeProject () {
      axios.get(this.$urlServer + 'dashboardControllers/summaryDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.series2 = dataFront.data[0].series
      })
    },
    dashActivity () {
      axios.get(this.$urlServer + 'dashboardControllers/activityDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.seriesmulti = dataFront.data[0].series
        this.options1 = dataFront.data[0].chartOptions
      })
    },
    sumarizeActivity () {
      axios.get(this.$urlServer + 'dashboardControllers/numberActivityDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.Activityclosed = dataFront.data[0].Activityclosed
        this.Pourcentageclosed = dataFront.data[0].Pourcentageclosed
        this.Activityinprogress = dataFront.data[0].Activityinprogress
        this.Pourcentageinprogress = dataFront.data[0].Pourcentageinprogress
        this.Pourcentageinprogress = dataFront.data[0].Pourcentageinprogress
        this.Activitylate = dataFront.data[0].Activitylate
        this.Pourcentagelate = dataFront.data[0].Pourcentagelate
        this.Totalactivity = dataFront.data[0].Totalactivity
        this.Pourcentagetotal = dataFront.data[0].Pourcentagetotal
        
      })
    },
    dashAssignment () {
      axios.get(this.$urlServer + 'dashboardControllers/assignedActivityDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.seriesAssignment = dataFront.data[0].series
        this.optionsAssignment = dataFront.data[0].chartOptions
      })
    },
    dashIndicator () {
      axios.get(this.$urlServer + 'dashboardControllers/indicatorDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.data = dataFront.data
      })
    },
    dashCrossIndicator () {
      axios.get(this.$urlServer + 'dashboardControllers/crossIndicatorDashboard.php', {
        params: {
          clientId: this.clientId
        }
      }).then((dataFront) => {
        this.crossdata = dataFront.data
      })
    },
    
    showDashboard () {
      this.listTestimony()
      this.summarizeProject()
      this.dashActivity()
      this.dashAssignment()
      this.sumarizeActivity()
      this.dashIndicator()
      this.projectId = this.group
    },
    

    exportActivity (id) {
      this.projectId = id
      this.showExport = true
    },

    exportTable () {
      // naive encoding to csv format
      const content = [ this.columns.map(col => wrapCsvValue(col.label)) ].concat(
        this.data.map(row => this.columns.map(col => wrapCsvValue(
          typeof col.field === 'function'
            ? col.field(row)
            : row[col.field === void 0 ? col.name : col.field],
          col.format
        )).join(','))
      ).join('\r\n')

      const status = exportFile(
        'table-export.csv',
        content,
        'text/csv'
      )

      if (status !== true) {
        this.$q.notify({
          message: 'Browser denied file download...',
          color: 'negative',
          icon: 'warning'
        })
      }
    },
    exportCrossTable () {
      // naive encoding to csv format
      const content = [ this.columns.map(col => wrapCsvValue(col.label)) ].concat(
        this.crossdata.map(row => this.columns.map(col => wrapCsvValue(
          typeof col.field === 'function'
            ? col.field(row)
            : row[col.field === void 0 ? col.name : col.field],
          col.format
        )).join(','))
      ).join('\r\n')

      const status = exportFile(
        'table-export.csv',
        content,
        'text/csv'
      )

      if (status !== true) {
        this.$q.notify({
          message: 'Browser denied file download...',
          color: 'negative',
          icon: 'warning'
        })
      }
    }
  },

  components: {
    'export-csv': require('components/activity/ExportCsv.vue').default
  }
}
</script>
