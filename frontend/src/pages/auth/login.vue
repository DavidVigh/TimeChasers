<template>
    <BaseLayout>
        
        <AuthLayout>
            
            <h1 class="my-5 text-4xl font-bold leading-tight tracking-tight text-white">
                      Sign in to your account
                  </h1>
                <FormKit type="form" form-class="flex w-4/5 flex-col items-center" messages-class="hidden" :actions="false" @submit="login">
            
                    <FormKit
                    name="username"
                    label="Username"
                    type="text"
                    placeholder="CoolUserName"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 placeholder-gray-400"
                    messages-class="text-red-400 text-md mb-1"
                    validation="required" />
            
                    <FormKit
                    name="password"
                    type="password"
                    label="Password"
                    placeholder="••••••••"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 placeholder-gray-400"
                    messages-class="text-red-400 text-md mb-1"
                    validation="required" />
            
                    <FormKit
                    type="submit"
                    outer-class="w-3/5"
                    input-class="w-full mt-4 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                    label="Sign In" />
                    </FormKit>
            
                    <p class="my-3 text-sm font-light text-gray-500 dark:text-gray-400">Don’t have an account yet?
            
                        <RouterLink class="font-medium text-blue-600 hover:underline dark:text-blue-500"
                    to="/auth/register">Sign Up</RouterLink>
            
                </p>
        </AuthLayout>

    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import AuthLayout from '@layouts/AuthLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs'

export default {
    components: {
        BaseLayout,
        AuthLayout
    },
    methods:{
        async login(data, node){  
            try {
                await useAuthStore().login(data)   
            } catch (err) {
                node.setErrors(
                    err.response.data.errors
                )
            }
        }
    }
}
</script>