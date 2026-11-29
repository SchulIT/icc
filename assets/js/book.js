import { createApp } from 'vue/dist/vue.esm-browser.prod';
import axios from 'axios';
import VueAxios from 'vue-axios';

import Translations from './plugins/trans.js';
import LessonCancelBulkButton from './components/book/LessonCancelBulkButton.js';
import LessonAttendanceInfo from './components/book/LessonAttendanceInfo.js';
import Entry from './components/entry/Entry.js';
import SuppressButton from './components/integrity_check/SuppressButton.js';
import Attendance from './components/student/Attendance.js';
import AttendanceOverview from './components/student/AttendanceOverview.js';
import Students from './components/entry/Students.js';

const app = createApp({
    components: {
        Entry,
        LessonCancelBulkButton,
        LessonAttendanceInfo,
        Attendance,
        AttendanceOverview,
        SuppressButton,
        Students
    },
    methods: { },
    data() {
        return { };
    },
    mounted() {
        document.dispatchEvent(new CustomEvent('vue-mounted', {
            detail: { $container: this.$el }
        }));
    }
});

let axiosWithoutInterceptors = axios.create();
axiosWithoutInterceptors.interceptors.request.clear();

let lastAuthCheck = null;
let checkIntervalInMilliseconds = 10 * 1000; //10mins

axios.interceptors.request.use(
    async function (config) {
        let authenticated = await axiosWithoutInterceptors.get('/authenticated');
        if(authenticated.data.authenticated === true) {
            lastAuthCheck = new Date().getTime();
            return config;
        }

        location.reload();
    },
    function (error) {
        return Promise.reject(error);
    },
    {
        synchronous: false,
        runWhen: () => lastAuthCheck === null || lastAuthCheck < (new Date().getTime() - checkIntervalInMilliseconds)
    }
);

app.use(Translations);
app.use(VueAxios, axios);
app.mount('#app');
