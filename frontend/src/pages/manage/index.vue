<template>
    <BaseLayout>
        <h1 class="text-2xl md:text-4xl mt-5 text-center font-bold text-white">What would you like to manage?</h1>

        <div class="flex flex-wrap justify-center gap-4 p-4 mt-3">
            <div class="w-full sm:w-[48%] lg:w-[23%] p-6 bg-gray-800 border border-gray-700 rounded-lg shadow-sm">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-white text-center">Circuits</h5>
                <p class="mb-3 font-normal text-gray-400 h-[35px] sm:h-[75px]">Add, edit, or remove racing circuits and their details</p>
                <div class="text-center">
                    <RouterLink to="/manage/circuits"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-800">
                        Manage Circuits
                    </RouterLink>
                </div>
            </div>
                
            <div class="w-full sm:w-[48%] lg:w-[23%] p-6 bg-gray-800 border border-gray-700 rounded-lg shadow-sm">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-white text-center">Users</h5>
                <p class="mb-3 font-normal text-gray-400 h-[35px] sm:h-[75px]">Manage user accounts, and roles</p>
                <div class="text-center">
                    <RouterLink to="/manage/users"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-800">
                        Manage Users
                    </RouterLink>
                </div>
            </div>

            <div class="w-full sm:w-[48%] lg:w-[23%] p-6 bg-gray-800 border border-gray-700 rounded-lg shadow-sm">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-white text-center">Laptimes</h5>
                <p class="mb-3 font-normal text-gray-400 h-[35px] sm:h-[75px]">Review, verify, and manage submitted lap times</p>
                <div class="text-center">
                    <RouterLink to="/manage/laptimes"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-800">
                        Manage Laptimes
                    </RouterLink>
                </div>
            </div>

            <div class="w-full sm:w-[48%] lg:w-[23%] p-6 bg-gray-800 border border-gray-700 rounded-lg shadow-sm">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-white text-center">Cars</h5>
                <p class="mb-3 font-normal text-gray-400 h-[35px] sm:h-[75px]">Update car specifications, and details</p>
                <div class="text-center">
                    <RouterLink to="/manage/cars"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-800">
                        Manage Cars
                    </RouterLink>
                </div>
            </div>
        </div>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { mapState } from 'pinia'



export default {

    components: {
        BaseLayout,
    },
    computed: {
        ...mapState(useAuthStore, ['user'])
    },
}
</script>