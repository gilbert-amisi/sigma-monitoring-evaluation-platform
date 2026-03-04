<template>
    <div class="q-pa-md" v-if="typeUser=='Meal Manager' || typeUser=='Country Director' || typeUser=='Head Office'">
          <q-page padding>
  
                <q-card class="my-card" flat bordered>
                  <q-item>
                    <q-item-section>
                      <q-item-label class="text-bold" style="font-size: x-large; font-family: Gill Sans MT;" header>
                        COUNTRY PORTFOLIO SUMMARY
                      </q-item-label>
                    </q-item-section>
                    <q-item-section side>
                      <div class="col-auto">
                        <q-btn color="primary" dense icon="more_vert" to="/dashboard" label="More details">
                        </q-btn>
                      </div>
                    </q-item-section>
  
                  </q-item>
  
                  <q-separator />

                  <q-card-section>
                    <div class="flex flex-center items-start q-gutter-md">
                    
                      <q-responsive :ratio="15/3" class="col"> 
                        <q-card class="rounded-borders text-white q-pa-sm flex" style="background: radial-gradient(circle, #c5d8e8 0%, #6b2323 10%)">
                          <div class="text-subtitle2">
                            $US {{ budget }}
                          </div>
                          <q-space></q-space>
                          <div>
                            <q-icon name="currency_exchange" color="white" size="20px"></q-icon>
                          </div>
                          <q-linear-progress size="5px" :value="percentbudget/100" color="grey-5">
                        </q-linear-progress>
                          <div>
                            Budget consumption rate
                          </div>
                          <q-space></q-space>
                          <div>
                            {{ percentbudget}}%
                          </div>
                        </q-card>
                      </q-responsive>

                      <q-responsive :ratio="15/3" class="col">
                        <div class="rounded-borders text-white q-pa-sm flex" style="background: radial-gradient(circle, #35a2ff 0%, #014a88 100%)">
                          <div class="text-subtitle2">
                            {{ indicator }}
                          </div>
                          <q-space></q-space>
                          <div>
                            <q-icon name="flag" color="white" size="20px"></q-icon>
                          </div>
                          <q-linear-progress size="5px" :value="percentindicator/100" color="grey-5">
                        </q-linear-progress>
                          <div>
                            Performance indicators' achievement rate
                          </div>
                          <q-space></q-space>
                          <div>
                            {{percentindicator}}%
                          </div>
                        </div>
                      </q-responsive>

                      <q-responsive :ratio="15/3" class="col">
                        <div class="rounded-borders bg-accent text-white q-pa-sm flex">
                          <div class="text-subtitle2">
                            {{Programsclosed}}
                          </div>
                          <q-space></q-space>
                          <div>
                            <q-icon color="grey-3" size="20px" name="schedule" />
                          </div>
                          <q-linear-progress size="5px" :value="percentprogram/100" color="grey-5">
                        </q-linear-progress>
                          <div>
                            Programs achievement rate
                          </div>
                          <q-space></q-space>
                          <div>
                            {{percentprogram}}%
                          </div>
                        </div>
                      </q-responsive>
                    </div>

                  </q-card-section>

                  <q-separator />
  
                  <q-card-section horizontal>
                      <q-card-section class="col-4">
                        <q-list class="full-width" bordered separator>
                          <q-item clickable v-ripple>
                            <q-item-label class="text-h6">Budget consumption per program in $US</q-item-label>
                          </q-item>
  
                          <q-item clickable v-ripple>
                            <apexchart width="400" height="350" type="bar" :options="optionsbudget" :series="seriesbudget"></apexchart>
                            
                          </q-item>
                        </q-list>
                      </q-card-section>
  
                      <q-separator vertical />

                      <q-card-section class="col-4">
                        <q-list class="full-width" bordered separator>
                          <q-item clickable v-ripple>
                            <q-item-label class="text-h6">Indicator achievement per program</q-item-label>
                          </q-item>
  
                          <q-item clickable v-ripple>
                            <apexchart width="400" height="350" type="bar" :options="optionsindicator" :series="seriesindicator"></apexchart>
                            
                          </q-item>
                        </q-list>
                      </q-card-section>
  
                      <q-separator vertical />
  
                      <q-card-section class="col-4">
                        <q-list class="full-width" bordered separator>
                          <q-item clickable v-ripple>
                            <q-item-label class="text-h6">Time consumption per program in progress</q-item-label>
                          </q-item>
  
                          <q-item clickable v-ripple>
  
                            <apexchart width="400" height="350" type="bar" :options="optionstime" :series="seriestime"></apexchart>
                    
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
            <q-dialog v-model="showExport" persistent>
                <export-csv :projectId="projectId"></export-csv>
            </q-dialog>
          </q-page>
    </div>
  </template>
  
  <script>
  import axios from 'axios'
  import Vue from 'vue'
  import VueApexCharts from 'vue-apexcharts'
  import mysession from 'vue-session'
  Vue.use(mysession)
  
  Vue.component('apexchart', VueApexCharts)

  
  export default {
    data () {
      return {
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3),
        clientId: this.$session.get(7),

        programs: [],
        budgets: [],
        budget: null,
        percentbudget: null,
        indicator: null,
        percentindicator: null,
        Programsclosed: null,
        percentprogram: null,

        seriesbudget: [],
        optionsbudget: {},

        seriesindicator: [],
        optionsindicator: {},

        seriestime: [],
        optionstime: {},

      }
    },
    created () {
      this.chartBudget()
      this.chartIndicator()
      this.chartTime()
      this.sumarizeWallet()
      this.$q.loading.show({
        backgroundColor: 'purple-1',
        delay: 0
      })
      setTimeout(() => {
        this.$q.loading.hide()
      }, 1300)
    },
    methods: {
      chartBudget () {
        axios.get(this.$urlServer + 'walletControllers/budgetWalletDash.php', {
          params: {
            clientId: this.clientId
          }
        }).then((dataFront) => {
          this.seriesbudget = dataFront.data[0].series
          this.optionsbudget = dataFront.data[0].chartOptions
        })
      },
      chartIndicator () {
        axios.get(this.$urlServer + 'walletControllers/indicatorWalletDash.php', {
          params: {
            clientId: this.clientId
          }
        }).then((dataFront) => {
          this.seriesindicator = dataFront.data[0].series
          this.optionsindicator = dataFront.data[0].chartOptions
        })
      },
      chartTime () {
        axios.get(this.$urlServer + 'walletControllers/timeWalletDash.php', {
          params: {
            clientId: this.clientId
          }
        }).then((dataFront) => {
          this.seriestime = dataFront.data[0].series
          this.optionstime = dataFront.data[0].chartOptions
        })
      },
      sumarizeWallet () {
        axios.get(this.$urlServer + 'walletControllers/summaryWalletDash.php', {
          params: {
            clientId: this.clientId
          }
        }).then((dataFront) => {
          this.budget = dataFront.data[0].Consumedbudget
          this.percentbudget = dataFront.data[0].Pourcentageconsumed
          this.indicator = dataFront.data[0].Achievedindicateur
          this.percentindicator = dataFront.data[0].Pourcentageachived
          this.Programsclosed = dataFront.data[0].Programclosed
          this.percentprogram = dataFront.data[0].Pourcentageclosed
        })
      }
    }
  }
  </script>
  