<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-primary">LIBRARY OF PROJECT {{ this.codeProject }} </q-toolbar-title>
                <q-space />
                <q-btn outline dense label="Add new file" icon="library_add" color="primary" @click="showAddLibrary = true"></q-btn>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>
                    <q-table bordered separator="cell" title="Panel of documents archived"
                        :data="data"
                        :columns="columns"
                        row-key="name"
                        binary-state-sort
                        :filter="filter" 
                        >
                        <template v-slot:body="props">
                          <q-tr :props="props">
                            <q-td key="Action" :props="props">
                              <q-btn @click="deleteFile(props.row.value)" side flat dense icon="delete" color="negative" title="Remove file from library"></q-btn>
                            </q-td>                  
                            <q-td key="name" :props="props">
                              {{ props.row.name }}
                            </q-td>
                            <q-td key="Type" :props="props">
                              {{ props.row.Type }}
                            </q-td>
                            <q-td key="File" :props="props">
                              <q-btn tag="a" target="_blank" :href="props.row.File" :title="props.row.FileName" color="negative" outline dense icon="picture_as_pdf" label="Open file">
                              </q-btn>
                            </q-td>
                            <q-td key="Date" :props="props">
                              <div class="text-pre-wrap">{{ props.row.Date }}</div>
                            </q-td>
                            <q-td key="Comment" :props="props">
                              <div v-html="props.row.Comment"></div>
                              <q-popup-edit v-model="props.row.Comment" title="Add Comment here" icon="comment" buttons v-slot="scope">
                                <q-input v-model="scope.value" dense autofocus />
                              </q-popup-edit>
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
                    <q-dialog v-model="showAddLibrary" persistent>
                        <add-library :idProject="idProject" :codeProject="codeProject"></add-library>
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
        { name: 'Action', align: 'center', label: 'Action', field: 'Action' },
        {
          name: 'name',
          required: true,
          label: 'Document title',
          align: 'left',
          field: row => row.name,
          format: val => `${val}`,
          sortable: true
        },
        { name: 'Type', align: 'left', label: 'Document Type', field: 'Type', sortable: true },
        { name: 'File', align: 'center', label: 'File', field: 'File' },
        { name: 'Date', label: 'Archiving Date', field: 'Date', sortable: true },
        { name: 'Comment', label: 'Comment', field: 'Comment' },
        
    ]
export default {
    props: {
        idProject: null,
        codeProject: null
    },
  data () {
    return {
        testimonials: [],
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3),
        showAddLibrary: false,
        columns,
        data: [],
        filter: '',
    }
  },
  created () {
    this.listFiles()
  },
  methods: {
    listFiles () {
      axios.get(this.$urlServer + 'libraryControllers/listLibrary.php', {
        params: {
          projectId: this.idProject
        }
      }).then((dataFront) => {
        this.data = dataFront.data
      })
    },
    deleteFile (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this file ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'libraryControllers/deleteLibrary.php', {
              params: {
                libraryId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'File successfully removed from library!',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listFiles()
            })
        })
    }
  },

  components: {
    'add-library': require('components/library/AddLibrary.vue').default
  }
}
</script>

<style lang="sass" scoped>
.my-card
  width: 48%
  height: 100%
</style>
