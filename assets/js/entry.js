import { createApp } from 'vue/dist/vue.esm-browser.prod';
import axios from 'axios';
import VueAxios from "vue-axios";

import Translations from './plugins/trans.js';
import Students from './components/entry/Students.js';

const app = createApp({
    data() {
        return {
            isSubstitution: false
        }
    },
    components: {
        Students
    },
    methods: {

    },
    mounted() {
        document.dispatchEvent(new CustomEvent('vue-mounted', {
            detail: { $container: this.$el }
        }));
    }
})

app.use(Translations);
app.use(VueAxios, axios);
app.mount('#app');
