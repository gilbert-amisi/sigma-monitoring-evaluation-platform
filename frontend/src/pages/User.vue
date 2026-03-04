<template>
  <q-page class="q-pa-sm"  v-if="$session.get(3)=='Meal Manager' || $session.get(3)=='IES Admin' || $session.get(3)=='Program Admin'">
    <q-layout
      view="hHh Lpr lff"
      container
      flat
      style="height: 700px"
      class="shadow-2 rounded-borders"
    >
      <q-header class="bg-grey-2 text-black">
        <q-toolbar>
          <q-toolbar-title class="text-h6">PANEL OF PARTNERS & MANAGERS</q-toolbar-title>
          <q-space />
          <q-tabs v-model="tab" shrink inline-label>
            <q-tab flat dense name="users" label="All Actors" icon="people" class="text-primary" />
            <q-tab flat dense name="implementors" label="Implementation actors" title="In-house staff and partners in charge of implementation" icon="real_estate_agent" class="text-purple" />    
          </q-tabs>
        </q-toolbar>
      </q-header>
      <q-page-container>
        <q-page>
          <q-tab-panels v-model="tab" animated>
            <q-tab-panel name="users">
              <q-markup-table flat bordered separator="cell">
                <thead class="bg-grey-2 text-subtitle">
                  <th colspan="8">
                    <div class="row no-wrap items-center">
                      <div class="text-h6 q-ml-md text-dark">All Actors & Users</div>
                      <q-space />
                      <q-btn icon-right="add" label="Add new actor" color="primary" @click="showAddUser = true"/>   
                    </div>
                  </th>
                  <tr>
                    <th class="text-center" style="width: 30px;">#</th>
                    <th class="text-left"><b class="text-subtitle2">Username</b> </th>
                    <th class="text-left"><b class="text-subtitle2">Type</b></th>
                    <th class="text-left"><b class="text-subtitle2">E-mail</b></th>
                    <th class="text-left"><b class="text-subtitle2">Phone</b></th>
                    <th class="text-left"><b class="text-subtitle2">Status</b></th>
                    <th class="text-center"><b class="text-subtitle2">Actions</b></th>
                  </tr>
                </thead>
                <tbody v-for="user in users" :key="user.value" v-if="$session.get(3)=='IES Admin'">
                  <tr>
                    <td class="text-left" style="width: 30px;">
                      <q-avatar size="3em" color="light-blue" text-color="white">{{ user.label.charAt(0).toUpperCase() }}</q-avatar>
                    </td>
                    <td class="text-left">{{ user.label }}</td>
                    <td class="text-left">{{ user.Type }}</td>
                    <td class="text-left">{{ user.Email }}</td>
                    <td class="text-left">{{ user.Telephone }}</td>
                    <td class="text-left">{{ user.Status }}</td>
                    <td class="text-center">
                      <div class="q-gutter-sm">
                        <q-btn class="col" v-if="user.Status=='active'" @click="disableUser(user.value)"
                          no-caps flat dense color="orange" icon="close" title="Disable user"  
                        ></q-btn>
                        <q-btn class="col" v-if="user.Status=='Disabled'" @click="enableUser(user.value)"
                          side flat no-caps dense color="accent" icon="refresh" title="Enable user" 
                        ></q-btn>
                        <q-btn class="col" @click="editUser(user.value, user.label, user.Email, user.Telephone, user.Type)"
                          flat no-caps dense color="primary" icon="edit" title="Edit user" 
                        ></q-btn>
                        <q-btn class="col" @click="deleteUser(user.value)"
                        flat no-caps dense color="negative" icon="delete" title="Delete user"  
                        ></q-btn>
                      </div>
                    </td>
                    
                  </tr>
                  <q-separator></q-separator>
                </tbody>
                <tbody v-for="user in users" :key="user.value" v-if="$session.get(7)==user.Clientid">
                  <tr>
                    <td class="text-left" style="width: 30px;">
                      <q-avatar size="3em" color="light-blue" text-color="white">{{ user.label.charAt(0).toUpperCase() }}</q-avatar>
                    </td>
                    <td class="text-left">{{ user.label }}</td>
                    <td class="text-left">{{ user.Type }}</td>
                    <td class="text-left">{{ user.Email }}</td>
                    <td class="text-left">{{ user.Telephone }}</td>
                    <td class="text-left">{{ user.Status }}</td>
                    <td class="text-center">
                      <div class="q-gutter-sm">
                        <q-btn class="col" v-if="user.Status=='active'" @click="disableUser(user.value)"
                          no-caps flat dense color="orange" icon="close" title="Disable user"  
                        ></q-btn>
                        <q-btn class="col" v-if="user.Status=='Disabled'" @click="enableUser(user.value)"
                          side flat no-caps dense color="accent" icon="refresh" title="Enable user" 
                        ></q-btn>
                        <q-btn class="col" @click="editUser(user.value, user.label, user.Email, user.Telephone, user.Type)"
                          flat no-caps dense color="primary" icon="edit" title="Edit user" 
                        ></q-btn>
                        <q-btn class="col" @click="deleteUser(user.value)"
                        flat no-caps dense color="negative" icon="delete" title="Delete user"  
                        ></q-btn>
                      </div>
                    </td>
                    
                  </tr>
                  <q-separator></q-separator>
                </tbody>
              </q-markup-table>
            </q-tab-panel>

            <q-tab-panel name="implementors">
              <q-markup-table flat bordered separator="cell">
                  <thead class="bg-grey-1">
                    <tr>
                      <th colspan="7">
                        <div class="row no-wrap items-center">
                          <div class="text-h6 q-ml-md text-dark">Implementation Actors (In-house staff & Partners)</div>
                          <q-space />
                          <q-btn dense label="Add new implemention actor" icon="queue" color="accent" @click="showAddImplementor = true"></q-btn>  
                        </div>
                      </th>
                    </tr>
                      <tr>
                          <th class="text-left">Name</th>
                          <th class="text-left">Type</th>
                          <th class="text-left">Responsable</th>
                          <th class="text-left">Email</th>
                          <th class="text-left">Phone</th>
                          <th class="text-center">Actions</th>
                      </tr>
                  </thead>
                  <tbody>
                    <tr v-for="implementor in implementors" :key="implementor.value" v-if="$session.get(7)==implementor.Clientid">
                        <td class="text-left">{{ implementor.label }}</td>
                        <td class="text-left">{{ implementor.Type }}</td>
                        <td class="text-left">{{ implementor.Username }}</td>
                        <td class="text-left">{{ implementor.Email }}</td>
                        <td class="text-left">{{ implementor.Phone }}</td>
                        
                        <td class="text-center">
                            <q-btn @click="editImplementor(implementor.value, implementor.label, implementor.UserId, implementor.Username, implementor.Type, implementor.Phone, implementor.Email)" flat dense icon="edit" color="primary" title="Edit this project implementor"></q-btn>
                            <q-btn @click="deleteImplementor(implementor.value)" side flat dense icon="delete" color="negative" title="Delete this project implementor"></q-btn>
                        </td>
                    </tr>
                    <q-separator></q-separator>
                  </tbody>
              </q-markup-table>
        <q-dialog v-model="showEditImplementor" persistent>
          <edit-implementor :idPerformer="idPerformer" :namePerformer="namePerformer" :userIdPerformer="userIdPerformer" :usernamePerformer="usernamePerformer" 
                            :typePerformer="typePerformer" :phonePerformer="phonePerformer" :emailPerformer="emailPerformer">
          </edit-implementor>
        </q-dialog>
            </q-tab-panel>
          </q-tab-panels>
          
          <q-dialog v-model="showAddUser" persistent>
            <add-user></add-user>
          </q-dialog>
          <q-dialog v-model="showEditUser" persistent>
            <edit-user :idUser="idUser" :nameUser="nameUser" :useremail="useremail" :userphone="userphone" :usertype="usertype"></edit-user>
          </q-dialog>
          <q-dialog v-model="showAddImplementor" persistent>
              <add-implementor></add-implementor>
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
export default {
  data () {
    return {
      tab: 'users',
      showAddUser: false,
      showEditUser: false,
      showAddImplementor: false,
      showEditImplementor: false,
      users: [],
      implementors: [],
      idUser: null,
      nameUser: null, 
      useremail: null, 
      userphone: null, 
      usertype: null
    }
  },
  methods: {
    listUsers () {
      axios.get(this.$urlServer + 'userControllers/listUser.php', {
      }).then((dataFront) => {
        this.users = dataFront.data
      })
    },
    enableUser (id) {
        this.$q.dialog({
            title: 'Confirm Closing',
            message: 'Do you really want to enable this user ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'userControllers/updateStatus.php', {
              params: {
                userId: id,
                status: 'active'
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'User successfully enabled !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listUsers()
            })
        })
    },
    disableUser (id) {
        this.$q.dialog({
            title: 'Confirm Closing',
            message: 'Do you really want to disable this user ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'userControllers/updateStatus.php', {
              params: {
                userId: id,
                status: 'Disabled'
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'User successfully disabled !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listUsers()
            })
        })
    },
    deleteUser (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this user ? \n Not that user deletion includes deletion of all its actions',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'userControllers/deleteUser.php', {
              params: {
                userId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'User successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listUsers()
            })
        })
    },
    editUser (idUser, nameUser, useremail, userphone, usertype) {
      this.idUser = idUser
      this.nameUser = nameUser
      this.useremail = useremail
      this.userphone = userphone
      this.usertype = usertype
      this.showEditUser= true
    },
    listImplementors () {
        axios.get(this.$urlServer + 'performerControllers/listPerformer.php', {
        }).then((dataFront) => {
            this.implementors = dataFront.data
        })
      },
      editImplementor (idPerformer, namePerformer, userIdPerformer, usernamePerformer, typePerformer, phonePerformer, emailPerformer) {
        this.idPerformer = idPerformer
        this.namePerformer = namePerformer
        this.userIdPerformer = userIdPerformer
        this.usernamePerformer = usernamePerformer
        this.typePerformer = typePerformer
        this.phonePerformer = phonePerformer
        this.emailPerformer = emailPerformer
        this.showEditImplementor = true
      },
      deleteImplementor (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this implementation actor ? \n Not that implementor deletion includes deletion of all its assignnments & reports',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'performerControllers/deletePerformer.php', {
              params: {
                performerId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Implementor successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listImplementors()
            })
        })
      }
  },
  created () {
    this.listUsers()
    this.listImplementors()
  },
  components: {
    'add-user': require('components/user/AddUser.vue').default,
    'edit-user': require('components/user/EditUser.vue').default,
    'add-implementor': require('components/project/AddImplementor.vue').default,
    'edit-implementor': require('components/project/EditImplementor.vue').default
  }
}
</script>
