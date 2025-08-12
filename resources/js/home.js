import { createApp } from 'vue/dist/vue.esm-bundler'
import HomeExample from "./components/HomeExample.vue";

const homeApp = createApp({
  name: 'HomeApp',
    components: {
        'home-example': HomeExample
    },
})

homeApp.mount('#home')

