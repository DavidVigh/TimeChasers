<template>
    <BaseLayout>
        <AuthLayout>

            <h1 class="my-5 text-4xl font-bold leading-tight tracking-tight text-white">
                      Create an account
                  </h1>
        
            <FormKit type="form" form-class="flex w-4/5 flex-col items-center" message-class="hidden" :actions="false" @submit="register">
    
                <FormKit
                    name="username"
                    type="text"
                    label="Username"
                    validation="required|length:3,25"
                    placeholder="Enter your username"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 placeholder-gray-400"
                    messages-class="text-red-400 text-md mb-1"
                />

                <FormKit
                    name="firstname"
                    type="text"
                    label="Firstname"
                    validation="required"
                    placeholder="Enter your first name"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 placeholder-gray-400"
                    messages-class="text-red-400 text-md mb-1"
                />
                <FormKit
                    name="lastname"
                    type="text"
                    label="Lastname"
                    validation="required"
                    placeholder="Enter your last name"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 placeholder-gray-400"
                    messages-class="text-red-400 text-md mb-1"
                />

                <FormKit
                    name="email"
                    type="email"
                    label="E-mail"
                    validation="required"
                    placeholder="Enter your email address"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 placeholder-gray-400"
                    messages-class="text-red-400 text-md mb-1"
                />

                <FormKit
                    name="phone"
                    type="text"
                    label="Phone (Optional)"
                    placeholder="Enter your phone number"
                    help="E.g.: +44 7911 123456 or 07123 456789"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 placeholder-gray-400"
                    messages-class="text-red-400 text-md mb-1"
                    help-class="text-white text-sm mt-1"
                />

                <FormKit
                    name="birth"
                    type="date"
                    label="Birth"
                    :validation="`required|date_before:${new Date()}`"
                    placeholder="Select your birth date"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5"
                    messages-class="text-red-400 text-md mb-1"
                />

                <FormKit
                    name="password"
                    type="password"
                    label="Password"
                    validation="required|length:8"
                    placeholder="Enter your password"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 placeholder-gray-400"
                    messages-class="text-red-400 text-md mb-1"
                />

                <FormKit 
                    name="password_confirm"
                    type="password"
                    label="Confirm Password"
                    validation="required|confirm|length:8"
                    placeholder="Confirm your password"
                    outer-class="w-4/5 my-1"
                    input-class="w-full bg-gray-700 mb-1 border border-gray-600 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 placeholder-gray-400"
                    messages-class="text-red-400 text-md mb-1"
                />

                <FormKit 
                    type="submit"
                    outer-class="w-3/5 pb-3"
                    input-class="w-full mt-4 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                    label="Sign Up" 
                    
                />

                <p class="my-1 text-sm font-light text-gray-400">
                    Already have an account?
                    <RouterLink 
                        class="font-medium text-blue-500 hover:underline" 
                        to="/auth/login"
                    >
                        Sign In
                    </RouterLink>
                </p>

            </FormKit>

        </AuthLayout>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import AuthLayout from '@layouts/AuthLayout.vue'
import { http } from '@utils/http.mjs'
import { useToast } from "vue-toastification";

export default {
    components: {
        BaseLayout,
        AuthLayout
    },
    methods:{
        async register(data, node){
            try {
                data.password_confirmation = data.password_confirm
                delete data.password_confirm
                await http.post('/register', data)
                useToast().success("Successful registration!");
                setTimeout(() => {
                    this.$router.push({ name: '/auth/login'});
                }, 200);
            
            } catch (err) {
                node.setErrors(
                    err.response.data.errors
                )
            }
        }
    }
}
</script>