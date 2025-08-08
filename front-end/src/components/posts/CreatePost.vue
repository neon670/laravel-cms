<script setup>
import usePosts from '@/composables/posts';
import { reactive } from 'vue'

const form = reactive({
    title:'',
    description: ''
})

const {storePosts} = usePosts();

const createPost = async() =>{
    // console.log(form.title)
    await storePosts({...form})
    
}

</script>

<template>


<div class="grid grid-cols-3 gap-4">
    <form class="col-start-2 space-y-6" @submit.prevent="createPost" action="">
        <div class="space-y-4 rounded-md shadow-sm" action="">
            <div>
                <div class="mt-1">
                    <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                    <input v-model="form.title" type="text" 
                    class="
                    block w-full mt-1 
                    border-gray-300 
                    rounded-md shadow-sm 
                    focus:border-indigo-300
                    ">
                </div>
            </div>
            <div>
                <div class="mt-1">
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea v-model="form.description" type="text" 
                    class="
                    block w-full mt-1 
                    border-gray-300 
                    rounded-md shadow-sm 
                    focus:border-indigo-300
                    "></textarea> 
                </div>
            </div>
            <button class="bg-green-500 text-white rounded px-4 py-2 hover:bg-green-700" type="submit">Submit</button>
        </div>
    </form>
  
</div>

</template>
<style scoped>

</style>
