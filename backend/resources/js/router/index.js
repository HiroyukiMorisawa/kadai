import { createRouter, createWebHistory } from 'vue-router';
import TopPage from '../pages/TopPage.vue';
import MyRecordPage from '../pages/MyRecordPage.vue';
import ColumnPage from '../pages/ColumnPage.vue';

const routes = [
    {
        path: '/',
        name: 'TopPage',
        component: TopPage,
    },
    {
        path: '/record',
        name: 'MyRecordPage',
        component: MyRecordPage,
    },
    {
        path: '/column',
        name: 'ColumnPage',
        component: ColumnPage,
    },
    {
        path: '/challenge',
        name: 'ChallengePage',
        component: TopPage,
    },
    {
        path: '/notification',
        name: 'NotificationPage',
        component: TopPage,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;