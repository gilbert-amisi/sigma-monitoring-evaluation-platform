<template>
    <q-card class="my-card" style="height:auto">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label>NEW FILE IN PROJECT {{ codeProject }} LIBRARY</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
            <div class="row q-mb-sm">
                <q-input outlined :rules="[myRule]" v-model="title" ref="title" 
                label="Title of the file" class="col"   
                >
                </q-input>
            </div>
            <div class="row q-mb-sm">
                <q-select :options="types" outlined :rules="[myRule]" v-model="type" 
                    label="Category of document" class="col" emit-value ref="type"
                >
                </q-select>
            </div>
            <div class="row q-mb-sm">
              <q-file outlined :rules="[myRule]" method="POST" accept=".pdf, .doc, .docx, .xls, .xlsx, .png, .jpg, .jpeg, documents/*" @rejected="onRejected" 
                  v-model="file" label="File to archive" class="col" name="file"
                >
                <template v-slot:append>
                  <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                </template>
              </q-file>
            </div>
            <div class="row q-mb-sm">
                <q-editor v-model="comment" ref="comment" min-height="7rem" class="col" placeholder="Comment the document here" />
            </div>
          <div align="right">
            <q-btn
              icon="library_add"
              outline
              @click="addLibrary"
              label="Save file"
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
  const typeOptions = ['Activities implementation plan', 'Data collection tools', 'Indicator monitoring table', 'Learning Calendar', 'Logical framework', 'Monitoring & Evaluation Plan', 'Reports', 'Other']
  export default {
    props: ['idProject', 'codeProject'],
    data () {
      const addLibrary = () => {
        var frm = new FormData()
        frm.append('title', this.title)
        frm.append('type', this.type)
        frm.append('file', this.file)
        frm.append('comment', this.comment)
        frm.append('projectId', this.idProject)
        if (this.title !== null && this.type !== null && this.file !== null) {
          axios.post(this.$urlServer + 'libraryControllers/addLibrary.php', frm, {
            header: {
              'content-Type': 'multipart/form-data'
            }
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'File successfully added to library' + this.title,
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
      }
      const types = typeOptions
      return {
        addLibrary,
        title: null,
        type: null,
        file: null,
        comment: null,
        types
      }
    },
    methods: {
      myRule (val) {
        return new Promise((resolve, reject) => {
          setTimeout(() => {
            resolve(!!val || '* Required')
          }, 500)
        })
      }
    }
  }
  </script>
  <style lang="sass" scoped>
  </style>
  