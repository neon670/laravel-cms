import Vue from 'vue';
import Router from 'vue-router';

// Import components for routes
import Home from '@/components/home/Home.vue';
import AdminDashboard from '@/components/dashboard/AdminDashboard.vue';
import CreatePost from '@/components/posts/CreatePost.vue';
import ViewAllPosts from '@/components/posts/ViewAllPosts.vue';
import UpdatePost from '@/components/posts/UpdatePost.vue';
import ViewPost from '@/components/posts/ViewPost.vue';
import Absences from '@/components/absences/Absences.vue';
import {createRouter, createWebHistory} from 'vue-router'

Vue.use(Router);

export default new Router({
    mode: 'history',
    routes: [
        {
            path: '/',
            name: 'Home',
            component: Home
        },
        {
            path: '/dashboard/admin-dashboard',
            name: 'AdminDashboard',
            component: AdminDashboard
        },
        {
            path: '/posts/create-post',
            name: 'CreatePost',
            component: CreatePost
        },
        {
            path: '/posts/view-all-posts',
            name: 'ViewAllPosts',
            component: ViewAllPosts
        },
        {
            path: '/posts/update-post/:id',
            name: 'UpdatePost',
            component: UpdatePost,
            props: true
        },
        {
            path: '/posts/view-post/:id',
            name: 'ViewPost',
            component: ViewPost,
            props: true
        },
        {
            path: '/absences',
            name: 'Absences',
            component: Absences
        }
    ]
});
