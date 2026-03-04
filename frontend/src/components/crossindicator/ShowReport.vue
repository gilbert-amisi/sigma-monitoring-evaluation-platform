<template>
    <q-card class="my-card">
      <q-card-section>
        <div class="row bg-grey-1">
          <q-item-label class="text-h6"> Indicator achievement reports</q-item-label>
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

      </q-card-section>
      <q-separator />
      <q-card-section class="bg-grey-2">
            
        <div class="q-pa-sm items-start q-gutter-sm">
            <q-card v-for="f in fills" :key="f.value" class=" my-card" style="overflow: scroll; height: 300px;" bordered>
                <q-item>
                <q-item-section>
                    <q-item-label class="text-h6">From {{f.Performer}}</q-item-label>
                    <q-item-label caption>
                    </q-item-label>
                </q-item-section>

                <q-item-section side>
                    <div class="col-auto">
                        <q-btn tag="a" v-if="f.FileName!=''" target="_blank" :href="f.Evidence" :title="f.FileName" color="negative" dense icon="attach_file" label="Show evidence">
                        </q-btn>
                    </div>
                </q-item-section>
                </q-item>

                <q-separator />

                <q-card-section horizontal>
                    <q-card-section style="width: 95%;">
                        <q-markup-table flat bordered separator="cell">
                            <tbody>
                                <tr>
                                    <td>Report Status</td>
                                    <td>{{ f.Status }}</td>
                                </tr>
                                <tr>
                                    <td>Value achieved</td>
                                    <td>{{ f.Achieved }}  ({{ f.Type }})</td>
                                </tr>
                                <tr>
                                    <td>Comment</td>
                                    <td  v-html="f.Comment"></td>
                                </tr>
                                <tr>
                                    <td>Submitted on</td>
                                    <td>{{f.Date}}</td>
                                </tr>
                            </tbody>
                        </q-markup-table>

                    </q-card-section>
                
                    <q-separator vertical />
                    <q-card-actions vertical class="justify-around">
                        <q-btn flat v-if="f.Status!='Validated'" round color="red" icon="favorite" title="Validate report" @click="validateFill(f.value)" />
                        <q-btn flat round color="red" icon="close" title="Mark as unvalidated" @click="cancelValidationFill(f.value)" />
                        <q-btn flat round color="negative" icon="delete" title="Delete report" @click="deleteFill(f.value)" />
                    </q-card-actions>

                </q-card-section>
            </q-card>
        </div>

    </q-card-section>
    </q-card>
  </template>

  <script>

  import vue from 'vue'
  import axios from 'axios'
  import mysession from 'vue-session'
  vue.use(mysession)

  export default {
    props: ['idIndicator', 'nameIndicator', 'targetIndicator', 'typeIndicator'],
    data () {
      return {
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3),
        clientId: this.$session.get(7),
        fills: []

      }
    },
    created () {
        this.listReports()
    },
    methods: {
      listReports () {
        axios.get(this.$urlServer + 'fillCrossIndicatorControllers/listFillCrossIndicatorByIndicator.php', {
          params: {
            indicatorId: this.idIndicator
          }
        }).then((dataFront) => {
            this.fills = dataFront.data
        })
      },
      validateFill (id) {
        this.$q.dialog({
            title: 'Confirm Validation',
            message: 'Do you really want to validate this report ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'fillCrossIndicatorControllers/setEvidenceStatus.php', {
                params: {
                  fillCrossId: id,
                  status: 'Validated'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Report successfully validated !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listReports()
            })
        })
    },
    cancelValidationFill (id) {
        this.$q.dialog({
            title: 'Confirm canceling',
            message: 'Do you really want to unvalidate this report ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'fillCrossIndicatorControllers/setEvidenceStatus.php', {
                params: {
                    fillCrossId: id,
                    status: 'Not validated'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Report successfully set to Unvalidated !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listReports()
            })
        })
    },
    deleteFill (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this report ? \n Note that this action is irreversible',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'fillCrossIndicatorControllers/deleteFillCrossIndicator.php', {
              params: {
                fillCrossId: id,
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Report successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listReports()
            })
        })
    }
    }
  }
</script>

<style lang="sass" scoped>
.my-card
  width: 100%
  max-width: 1200px,
</style>
  