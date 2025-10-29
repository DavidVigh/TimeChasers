<template>
    <BaseLayout>
        <div v-if="!loading">
            <h1 class="text-center mt-10 text-4xl font-bold">{{ pageUser.name }}</h1>

            <article class="flex flex-col lg:flex-row justify-between gap-6 lg:gap-x-20 p-4">
                <div class="flex flex-col gap-6 w-full lg:w-6/12 order-2 lg:order-none">
                    <div class="rounded-md bg-teal-950 p-5 mt-5 h-[450px] flex flex-col">
                        <h3 class="text-center text-2xl lg:text-4xl ps-3 font-bold mb-3">Laps Recorded</h3>
                        <div class="p-3 flex-1 overflow-y-auto">
                        <table
                            v-if="pageUserLaptimes.length > 0"
                            class="min-w-full border border-slate-500 border-collapse"
                        >
                            <thead>
                            <tr class="text-xl bg-slate-700 text-white">
                                <th class="text-center px-4 py-2 border-b-2 border-slate-500">Track</th>
                                <th class="text-center px-4 py-2 border-b-2 border-slate-500">Time</th>
                                <th class="text-center px-4 py-2 border-b-2 border-slate-500">Date</th>
                                <th class="text-center px-4 py-2 border-b-2 border-slate-500">More Info</th>
                            </tr>
                            </thead>
                            <tbody class="text-black text-center">
                            <tr
                                v-for="data in pageUserLaptimes"
                                :key="data.id"
                                class="h-12 odd:bg-gray-200 even:bg-gray-50 border-b border-slate-500"
                            >
                                <td class="px-4 py-2 text-sm md:text-base">{{ data.circuit.name }}</td>
                                <td class="px-4 py-2 font-mono text-sm md:text-base">{{ data.time }}</td>
                                <td class="px-4 py-2 text-sm md:text-base">{{ data.date }}</td>
                                <td class="px-4 py-2">
                                <RouterLink
                                    :to="{ name: '/circuits/[id]/racelaps/[rid]', params: { id: data.circuit.id, rid: data.id } }"
                                    class="inline-flex items-center justify-center focus:outline-none text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-semibold rounded-lg text-sm md:text-base px-4 py-2 md:px-6 md:py-2.5 shadow-md border border-blue-700 transition-all"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7
                                            -1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    View
                                </RouterLink>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        <div v-else class="flex items-center justify-center h-full">
                            <h3 class="text-3xl font-bold">No laps recorded.</h3>
                        </div>
                        </div>
                        <RouterLink
                        v-if="user && user.id == pageUser.id"
                        :to="{ name: '/users/addRacelap' }"
                        class="mt-4 block text-center text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 w-full mx-auto border border-blue-800"
                        >
                        Add Racelap
                        </RouterLink>
                    </div>

                    <div
                        v-if="pageUserPendingLaptimes.length > 0 && (user && user.id == pageUser.id)"
                        class="rounded-md bg-teal-950 p-5 h-[450px] flex flex-col"
                    >
                        <h3 class="text-center text-2xl lg:text-4xl ps-3 font-bold mb-3">Pending Laps</h3>
                        <div class="p-3 flex-1 overflow-y-auto">
                        <table class="min-w-full border border-slate-500 border-collapse">
                            <thead>
                            <tr class="text-xl bg-slate-700 text-white">
                                <th class="text-center px-4 py-2 border-b-2 border-slate-500">Track</th>
                                <th class="text-center px-4 py-2 border-b-2 border-slate-500">Time</th>
                                <th class="text-center px-4 py-2 border-b-2 border-slate-500">Date</th>
                                <th class="text-center px-4 py-2 border-b-2 border-slate-500">Actions</th>
                            </tr>
                            </thead>
                            <tbody class="text-black text-center">
                            <tr
                                v-for="data in pageUserPendingLaptimes"
                                :key="data.id"
                                class="h-12 odd:bg-gray-200 even:bg-gray-50 border-b border-slate-500"
                            >
                                <td class="px-4 py-2 text-sm md:text-base">{{ data.circuit.name }}</td>
                                <td class="px-4 py-2 font-mono text-sm md:text-base">{{ data.time }}</td>
                                <td class="px-4 py-2 text-sm md:text-base">{{ data.date }}</td>
                                <td class="px-4 py-2">
                                <button
                                    @click="showDelConfModal = true; delPendingRacelap = data"
                                    class="focus:outline-none text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-semibold rounded-lg text-sm px-4 py-2 shadow-md border border-red-700 transition-all"
                                >
                                    Delete
                                </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    </div>

                <div class="rounded-md bg-emerald-950 p-5 mt-5 w-full lg:w-6/12 h-full flex flex-col order-1 lg:order-none">
                    <h3 class="text-center text-2xl lg:text-4xl ps-3 font-bold mb-3">{{ pageUser.name }}'s details</h3>
                    <div class="flex flex-col h-full">
                        <div class="flex flex-col items-center p-3">
                            <img v-if="pageUser.image == null" 
                                :src="`https://ui-avatars.com/api/?name=${encodeURIComponent(pageUser.name)}`" 
                                alt="Profile Picture"
                                class="w-24 h-24 rounded-full object-cover">
                            <img v-else 
                                :src="`data:${pageUser.image.type};base64,${pageUser.image.image}`"
                                alt="Profile Picture" 
                                class="w-24 h-24 rounded-full object-cover">
                        </div>
                        
                        <div v-if="user && user.id == this.$route.params.id">
                            <div class="w-full flex justify-center gap-4 mb-4">
                                <button type="button" @click="OpenEditModal"
                                    class="focus:outline-none text-white bg-orange-400 hover:bg-orange-500 font-medium rounded-lg text-sm px-5 py-2.5">
                                    Change your data
                                </button>
                                <button type="button" @click="openPasswordModal"
                                    class="focus:outline-none text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-sm px-5 py-2.5">
                                    Change Password
                                </button>
                            </div>
                        </div>

                        <div class="mx-auto p-3 text-lg flex-1 w-full">
                            <ul class="text-white space-y-4 h-full">
                                <li class="flex justify-between items-center">
                                    <span class="font-semibold">Username:</span>
                                    <span>{{ pageUser.username }}</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="font-semibold">Email:</span>
                                    <span>{{ pageUser.email }}</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="font-semibold">Birthdate:</span>
                                    <span>{{ pageUser.birth }}</span>
                                </li>
                                <li class="flex-1">
                                    <div v-if="pageUser.description" class="h-full flex flex-col">
                                        <span class="font-semibold mb-2">Description:</span>
                                        <div class="bg-emerald-900 p-3 rounded-lg flex-1">
                                            <p class="whitespace-pre-line">{{ pageUser.description }}</p>
                                        </div>
                                    </div>
                                    <div v-else class="h-full flex items-center justify-between">
                                        <span class="font-semibold">Description:</span>
                                        <span class="text-gray-400">No Description</span>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <RouterLink 
                            :to="{ name: '/users/[id]/cars', params: { id: $route.params.id } }"
                            class="mt-4 flex justify-center text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
                            View their cars
                        </RouterLink>
                    </div>
                </div>
            </article>
        </div>
        <Loading v-else />
        <div v-if="IsEditingProfile"
            class="fixed inset-0 z-50 flex justify-center items-center bg-opacity-50 bg-black/75 backdrop-blur-sm">
            <div class="relative p-6 w-full max-w-md bg-gray-800 rounded-2xl shadow-xl max-h-[90vh] flex flex-col">
                <div class="flex items-center justify-between p-4 border-b border-gray-300 shrink-0">
                    <h3 class="text-2xl font-semibold text-white w-full">
                        Edit your data
                    </h3>
                    <button type="button"
                        class="absolute right-4 top-4 text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-full w-8 h-8 flex justify-center items-center"
                        @click="closeModal">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                    </button>
                </div>

                <div class="p-6 flex-1 overflow-y-auto">
                    <FormKit type="form" @submit="SubmitChanges" :actions="false"
                        class="flex flex-col gap-6 items-center text-center w-full"
                        messages-class="hidden">

                        <FormKit type="text" name="name" label="Name" validation="required" outer-class="w-full my-1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm mt-1" message-class="text-red-400"
                            :value="pageUser.name" />

                        <FormKit type="text" name="username" label="Username" validation="required" outer-class="w-full my-1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm mt-1" message-class="text-red-400"
                            :value="pageUser.username" />

                        <FormKit type="email" name="email" label="Email" validation="required" outer-class="w-full my-1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm mt-1" message-class="text-red-400"
                            :value="pageUser.email" />

                        <FormKit type="date" name="birth" label="Birth"
                            :validation="`required|date_before:${new Date()}`" outer-class="w-full my-1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm mt-1" message-class="text-red-400"
                            :value="pageUser.birth" />

                        <FormKit type="text" name="phone" label="Phone (Optional)" outer-class="w-full my-1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm" message-class="text-red-400"
                            help="E.g.: +44 7911 123456 or 07123 456789"
                            help-class="text-sm mt-1"
                            :value="pageUser.phone" />
                            
                        <FormKit type="textarea" name="description" label="Description (Optional)" validation="length:0,1000" outer-class="w-full my-1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900 h-48"
                            messages-class="text-red-400 text-sm" message-class="text-red-400"
                            :value="pageUser.description" />

                        <FormKit type="file" label="Upload your Profile Picture (Optional)" name="image" multiple="false"
                            help="Maximum 1 images (JPEG/PNG, max 2MB each)" accept=".jpg,.png,.jpeg" validation="max:1"
                            file-list-class="mt-4 mb-2 space-y-2 w-full"
                            file-item-class="grid grid-cols-[1fr_auto] items-center bg-gray-700 p-3 rounded-lg text-white w-full overflow-hidden min-w-0"
                            file-name-class="truncate text-sm min-w-0 overflow-hidden text-ellipsis whitespace-nowrap"
                            file-remove-class="text-red-400 hover:text-red-300 text-sm whitespace-nowrap px-2 overflow-hidden text-ellipsis"
                            help-class="text-gray-400 text-sm mt-2" no-files-class="hidden"
                            input-class=" block w-full text-sm text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-white hover:file:bg-blue-600"
                            messages-class=" text-red-400 text-sm mt-1" message-class="text-red-400" />

                        <div class="flex justify-center mt-8">
                            <FormKit type="submit" label="Save changes"
                                input-class="w-full max-w-xs bg-blue-600 text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-blue-700 transition" />
                        </div>
                    </FormKit>
                </div>
            </div>
        </div>

        <div v-if="IsChangingPassword"
            class="fixed inset-0 z-50 flex justify-center items-center bg-opacity-50 bg-black/75 backdrop-blur-sm">
            <div class="relative p-6 w-full max-w-md bg-gray-800 rounded-2xl shadow-xl max-h-[90vh] flex flex-col">
                <div class="flex items-center justify-between p-4 border-b border-gray-300 shrink-0">
                    <h3 class="text-2xl font-semibold text-white w-full">
                        Change Password
                    </h3>
                    <button type="button"
                        class="absolute right-4 top-4 text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-full w-8 h-8 flex justify-center items-center"
                        @click="closePasswordModal">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                    </button>
                </div>

                <div class="p-6 flex-1 overflow-y-auto">
                    <FormKit type="form" @submit="submitPasswordChanges" :actions="false"
                        class="flex flex-col gap-6 items-center text-center w-full"
                        messages-class="hidden">

                        <FormKit type="password" name="current_password" label="Current Password" validation="required|length:8"
                            outer-class="w-full my-1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm mt-1" />

                        <FormKit type="password" name="password" label="New Password" validation="required|length:8"
                            outer-class="w-full my-1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm mt-1" />

                        <FormKit type="password" name="password_confirm" label="Confirm New Password"
                            validation="required|confirm|length:8" outer-class="w-full my-1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm mt-1" />

                        <div class="flex justify-center mt-8">
                            <FormKit type="submit" label="Change Password"
                                input-class="w-full max-w-xs bg-blue-600 text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-blue-700 transition" />
                        </div>
                    </FormKit>
                </div>
            </div>
        </div>

        <ConfirmModal
            v-model:show="showDelConfModal"
            title="Delete Pending Lap Confirmation"
            confirm-text="Delete"
            cancel-text="Cancel"
            @confirm="deletePendingRacelap(delPendingRacelap.id)"
            @cancel="delPendingRacelap = null"
            :message="`Are you sure you want to delete the ${delPendingRacelap?.circuit?.name} lap with time ${delPendingRacelap?.time} (recorded on ${delPendingRacelap?.date})?`"
        />
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { http } from '@utils/http.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { mapState } from 'pinia'
import { useToast } from 'vue-toastification'
import Loading from '@components/Loading.vue'
import ConfirmModal from '@components/ConfirmModal.vue'

export default {
    data() {
        return {
            pageUser: null,
            pageUserLaptimes: [],
            pageUserPendingLaptimes: [],
            IsEditingProfile: false,
            loading: true,
            ProfilePicImage: null,
            IsChangingPassword: false,
            showDelConfModal: false,
            delPendingRacelap: null
        }
    },
    components: {
        BaseLayout,
        Loading,
        ConfirmModal
    },
    computed: {
        ...mapState(useAuthStore, ["user"]),
        isLoggedUser() {
            return this.user != null && this.pageUser.id == this.user.id
        }
    },
    methods: {
        async getMounted(){
            try {
                const respUser = await http.get(`/users/${this.$route.params.id}`)
                this.pageUser = respUser.data.data

                const respRacelap = await http.get(`/users/${this.$route.params.id}/racelaps`)
                this.pageUserLaptimes = respRacelap.data.data

                const resp = await http.get(`/users/${this.$route.params.id}/pending-racelaps`);
                this.pageUserPendingLaptimes = resp.data.data

                this.loading = false

            } catch {
                console.log("Error! Could not reach the API.")
            }
        },
        async SubmitChanges(data, node) {
            try {
                const resp = await http.post(`/users/${this.$route.params.id}?_method=PUT`, data, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem('token')}`
                    }
                });
                this.pageUser = resp.data.data;
                this.closeModal();
                useToast().success("Your data has been updated correctly")
            } catch (err) {
                err.response.data.errors.image = err.response.data.errors["image.0.file"];
                node.setErrors(
                    err.response.data.errors
                )
                useToast().error("Error updating your data");
            }
        },
        async submitPasswordChanges(data, node){
            data.password_confirmation = data.password_confirm
            delete data.password_confirm
            try {
                await http.put(`/users/${this.user.id}/password`, data, {
                    headers: {
                        'Content-Type': 'application/json',
                        Authorization: `Bearer ${localStorage.getItem('token')}`
                        
                    }
                });
                useToast().success("Password changed successfully");
                this.closePasswordModal();
            } catch (err) {
                node.setErrors(
                    err.response.data.errors
                )
                useToast().error("Error changing password");
            }
        },
        async deletePendingRacelap(id){
            try {
                await http.delete(`/racelaps/${id}/pending`, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem('token')}`
                    }
                });
                this.pageUserPendingLaptimes = this.pageUserPendingLaptimes.filter((racelap) => racelap.id !== id);
                useToast().success("Pending racelap deleted successfully");
            } catch (err) {
                useToast().error("Error deleting pending racelap");
            }
        },


        closeModal() {
            this.IsEditingProfile = false;
        },
        OpenEditModal() {
            this.IsEditingProfile = true;
        },
        openPasswordModal() {
        this.IsChangingPassword = true;
        },
        closePasswordModal() {
            this.IsChangingPassword = false;
        },
    },
    mounted() {
        this.getMounted()
    },
    watch: {
        '$route.params.id'(to, from) {
            this.getMounted()
        }
    }
}

</script>