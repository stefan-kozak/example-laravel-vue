import { createApp } from 'vue/dist/vue.esm-bundler'
import AboutUsExample from "./components/AboutUsExample.vue";

const aboutUs = createApp({
  name: 'AboutUsApp',
  components: {
    'about-us-example': AboutUsExample,
  }
})

aboutUs.mount('#about-us')

