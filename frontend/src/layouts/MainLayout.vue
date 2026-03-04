<template>
  <q-layout view="lHh Lpr lFf">
    <q-header elevated>
      <q-toolbar>
        <q-btn size="20px"
          flat
          dense
          round
          icon="menu"
          aria-label="Menu"
          @click="leftDrawerOpen = !leftDrawerOpen"
        />

        <q-toolbar-title>
          <q-item-label>IES SiGMA System</q-item-label> 
          <q-item-label caption class="text-white">Simple & Graphical System for Monitoring, Evaluation, Accountability & Learning </q-item-label> 

        </q-toolbar-title>
        <q-btn-dropdown v-if="mysession==true" stretch flat icon="account_circle" :label="username">
          <q-list bordered separator>
            <q-item-label header class="text-h6 text-center">ABOUT YOU</q-item-label>
            <q-separator />
            <div class="relative-center text-center">
                <q-avatar size="100px">
                  <q-img
                      :src="photo"
                      style="max-width: 100px; height: 100px;"
                      fit="Current photo"
                  >
                  </q-img>
                </q-avatar>
              </div>
              <q-separator />
            <q-item clickable v-close-popup tabindex="0">
              <q-item-section side>
                <q-icon name="key" color="accent" size="24px"></q-icon>
              </q-item-section>
              <q-item-section>
                <q-item-label>{{typeUser}}</q-item-label>
              </q-item-section>
            </q-item>
            <q-item clickable v-close-popup tabindex="0">
              <q-item-section side>
                <q-icon name="email" color="negative" size="24px"></q-icon>
              </q-item-section>
              <q-item-section>
                <q-item-label>{{email}}</q-item-label>
              </q-item-section>
            </q-item>
            <q-item clickable v-close-popup tabindex="0">
              <q-item-section side>
                <q-icon name="phone" color="green" size="24px"></q-icon>
              </q-item-section>
              <q-item-section>
                <q-item-label>{{phone}}</q-item-label>
              </q-item-section>
            </q-item>
            <q-item v-close-popup tabindex="0">
              <q-item-section>
                <q-btn @click="logoutUser()" size="12px" class="relative-right q-pr-sm" color="accent" icon="logout" title="Logout and return to home page"
                outline
                no-caps
                dense
                label="Logout">
              </q-btn>
              </q-item-section>
              <q-item-section>
                <q-btn @click="editProfile(userId, username, email, phone, photo)" outline dense size="12px" no-caps icon="settings" side color="primary" label="Settings" title="Edit your profile"/>
              </q-item-section>
            </q-item>
          </q-list>
        </q-btn-dropdown>
        <q-dialog v-model="showEditProfile" persistent>
          <edit-profile :userId="userId" :username="username" :email="email" :phone="phone" :photo="photo"></edit-profile>
        </q-dialog>

        <div v-if="mysession==false"> 
          <q-avatar rounded style="width: 100px; height: 100%;" color="primary">
            <img class="col"
                alt="Sigma logo"
                src="~assets/logologin.png"
              >
          </q-avatar>
        </div>
      </q-toolbar>
    </q-header>

    <q-drawer
      v-model="leftDrawerOpen"
      show-if-above
      bordered
      content-class="bg-grey-1"
    >
    <div>
        <q-list separator class="q-px-sm" style="font-size: 18px;">
          <q-item v-if="mysession==true">
            <img class="col"
                alt="Client logo"
                :src="clientLogo"
                style="width: 180px; height: 150px"
              >
          </q-item>
          <q-separator />
          <q-item to="/" exact clickable>
            <q-item-section avatar>
              <q-icon name="home"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>Home page</q-item-label>
              <q-item-label caption>Go to home page</q-item-label>
            </q-item-section>
          </q-item>
          <q-item to="/client" v-if="typeUser=='IES Admin'" exact clickable>
            <q-item-section avatar>
              <q-icon name="handshake"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>Client Partners</q-item-label>
              <q-item-label caption>Client organisations</q-item-label>
            </q-item-section>
          </q-item>
          <q-item to="/user" v-if="typeUser=='IES Admin'" exact clickable>
            <q-item-section avatar>
              <q-icon name="people"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>System users</q-item-label>
              <q-item-label caption>All users of system </q-item-label>
            </q-item-section>
          </q-item>
          <q-item to="/user" v-if="typeUser=='Program Manager' || typeUser=='Meal Manager'" exact clickable>
            <q-item-section avatar>
              <q-icon name="people"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>Staff & Partners</q-item-label>
              <q-item-label caption>Managers & Implementation actors </q-item-label>
            </q-item-section>
          </q-item>
          <q-item to="/programing" v-if="typeUser=='Program Manager' || typeUser=='Meal Manager'" exact clickable>
            <q-item-section avatar>
              <q-icon name="settings"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>Programs & Projects</q-item-label>
              <q-item-label caption>Programs & projects planning</q-item-label>
            </q-item-section>
          </q-item>
          <q-item to="/crossindicator" v-if="typeUser=='Program Manager' || typeUser=='Meal Manager'" exact clickable>
            <q-item-section avatar>
              <q-icon name="tour"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>Cross-cutting indicators</q-item-label>
              <q-item-label caption>Cross-programs/projects indicators planning</q-item-label>
            </q-item-section>
          </q-item>
          <q-item to="/performing" v-if="typeUser=='Focal point'" exact clickable>
            <q-item-section avatar>
              <q-icon name="bookmark"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>Reporting Panel</q-item-label>
              <q-item-label caption>Project implementation</q-item-label>
            </q-item-section>
          </q-item>
          <q-item to="/project" v-if="typeUser=='Project Manager'" exact clickable>
            <q-item-section avatar>
              <q-icon name="monitor"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>My Projects</q-item-label>
              <q-item-label caption>Projects under your management</q-item-label>
            </q-item-section>
          </q-item>
          
           <q-item to="/dashboard" v-if="typeUser=='Meal Manager' || typeUser=='Program Manager' || typeUser=='Project Manager' || typeUser=='Country Director'" exact clickable>
            <q-item-section avatar>
              <q-icon name="dashboard"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>Dashboard</q-item-label>
              <q-item-label caption>Projects & Indicators' performance visualisation</q-item-label>
            </q-item-section>
          </q-item>
          <q-item to="/wallet" v-if="typeUser=='Meal Manager' || typeUser=='Country Director' || typeUser=='Head Office'" exact clickable>
            <q-item-section avatar>
              <q-icon name="wallet"></q-icon>
            </q-item-section>
            <q-item-section>
              <q-item-label>Country Portfolio</q-item-label>
              <q-item-label caption>Country portfolio visualisation</q-item-label>
            </q-item-section>
          </q-item>
            <q-expansion-item
              icon="language"
              label="Set Languages"
            >
            <q-item exact clickable>
                <q-item-section>
                  <q-option-group 
                      :options="langOptions"
                      type="radio"
                      v-model="lang"
                      map-options
                      inline
                  />
                </q-item-section>
              </q-item>
            </q-expansion-item>
        </q-list>
      </div>
    </q-drawer>

    <q-page-container>
      <router-view 
        :getProgram="getProgram" :idProgram="idProgram" :codeProgram="codeProgram"
        :getProject="getProject" :idProject="idProject" :codeProject="codeProject"
        :getGoal="getGoal" :idGoal="idGoal" :codeGoal="codeGoal"
        :getResult="getResult" :idResult="idResult" :codeResult="codeResult"
        :getProduct="getProduct" :idProduct="idProduct" :codeProduct="codeProduct"
        :getActivity="getActivity" :idActivity="idActivity" :codeActivity="codeActivity" :nameActivity="nameActivity" :parameter="parameter"
        :getIndicator="getIndicator" :idIndicator="idIndicator" :nameIndicator="nameIndicator"
         />
    </q-page-container>
  </q-layout>
</template>

<script>
import languages from 'quasar/lang/index.json'
const appLanguages = languages.filter(lang =>
  [ 'fr', 'en-us' ].includes(lang.isoName)
)
import vue from 'vue'
import mysession from 'vue-session'
vue.use(mysession)
export default {
  name: 'MainLayout',
  components: {
  },
  data () {
    return {
      idProgram: null,
      codeProgram: null,
      idProject: null,
      codeProject: null,
      idGoal: null,
      codeGoal: null,
      idResult: null,
      codeResult: null,
      idProduct: null,
      codeProduct: null,
      idActivity: null,
      codeActivity: null,
      nameActivity: null,
      idIndicator: null,
      nameIndicator: null,
      parameter: null,
      leftDrawerOpen: false,
      mysession: false,
      lang: this.$q.lang.isoName,
      showEditProfile: false,
      userId: this.$session.get(1),
      username: this.$session.get(2),
      typeUser: this.$session.get(3),
      email: this.$session.get(4),
      phone: this.$session.get(5),
      photo: this.$session.get(6),
      clientId: this.$session.get(7),
      clientLogo: this.$session.get(8)
    }
  },

  watch: {
    lang (lang) {
      // dynamic import, so loading on demand only
      import(
        /* webpackInclude: /(de|en-us)\.js$/ */
        'quasar/lang/' + lang
        ).then(lang => {
        this.$q.lang.set(lang.default)
      })
    }
  },
  created () {
    this.langOptions = appLanguages.map(lang => ({
      label: lang.nativeName, value: lang.isoName
    }))
    if (this.$session.exists()) {
      if (this.$session.get(3) === 'Program Manager') {
        this.$router.push('/programing')
        this.mysession = true
      } else if (this.$session.get(3) === 'Project Manager') {
        this.$router.push('/project')
        this.mysession = true
      }else if (this.$session.get(3) === 'Meal Manager') {
        this.$router.push('/programing')
        this.mysession = true
      } else if (this.$session.get(3) === 'Focal point') {
        this.$router.push('/performing')
        this.mysession = true
      } else if (this.$session.get(3) === 'Country Director') {
        this.$router.push('/wallet')
        this.mysession = true
      } else if (this.$session.get(3) === 'IES Admin') {
        this.$router.push('/client')
        this.mysession = true
      } else {
        this.$q.dialog({
          title: 'Login error !',
          message: 'Either your e-mail/password are incorrect or your organisation subscription is expired',
          ok: {
            push: true
          },
          cancel: {
            color: 'negative'
          },
          persistent: true
        }).onOk(() => {
          this.$router.push('/')
        })
      }
    } else {
      this.mysession = false
      this.$router.push('/')
    }
  },
  methods: {
    getProgram (val, code) {
      this.idProgram=val
      this.codeProgram=code
    },
    getProject (val, code) {
      this.idProject=val
      this.codeProject=code
    },
    getGoal(val, code, parameter) {
      this.idGoal=val
      this.codeGoal=code
      this.parameter=parameter
    },
    getResult(val, code, parameter) {
      this.idResult=val
      this.codeResult=code
      this.parameter=parameter
    },
    getProduct(val, code, parameter) {
      this.idProduct=val
      this.codeProduct=code
      this.parameter=parameter
    },
    getActivity(val, code, name, parameter) {
      this.idActivity=val
      this.codeActivity=code
      this.nameActivity=name
      this.parameter=parameter
    },
    getIndicator(val, name, parameter) {
      this.idIndicator=val
      this.nameIndicator=name
      this.parameter=parameter
    },
    logoutUser () {
      this.$session.destroy()
      window.location.reload()
    },
    editProfile (id, name, email, phone, photo) {
      this.userId = id
      this.username = name
      this.email = email
      this.phone = phone
      this.photo = photo
      this.showEditProfile = true
    },
  },
  components: {
    'edit-profile': require('components/user/EditProfile.vue').default
  }
}
</script>
