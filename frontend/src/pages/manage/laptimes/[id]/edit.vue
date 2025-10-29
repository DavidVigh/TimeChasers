<template>
    <BaseLayout>
        <Loading v-if="loading" />
        <div v-else class="container mx-auto px-6 lg:px-12 py-8">
            <h1 class="text-2xl md:text-5xl text-gray-300 font-bold my-8 text-center">Edit Racelap</h1>
            <FormKit type="form" @submit="updateRacelap" :actions="false">
                <!-- Row 1: Two Columns -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Column 1: Racelap Details -->
                    <div>
                        <h3 class="text-lg md:text-2xl text-gray-300 font-bold mb-6">Racelap Details</h3>
                        <FormKit type="select" name="circuit_id" label="Circuit" :value="racelap.circuit.name"
                            outer-class="w-full" :options="circuitOption"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                        <FormKit type="number" name="racelap_id" label="Racelap ID" :value="racelap.id" disabled
                            outer-class="w-full" label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                        <FormKit type="time" name="time" label="Time" :value="racelap.time" min="00:00:01" step="1"
                            outer-class="w-full" label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                        <FormKit type="date" name="date" label="Date" :value="racelap.date" outer-class="w-full"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                        <FormKit type="url" name="video" label="Video" :value="racelap.video" outer-class="w-full"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                        <FormKit type="select" name="status" label="Status" v-model="racelap.status" :options="[
                            { value: 'pending', label: 'Pending' },
                            { value: 'approved', label: 'Approved' },
                            { value: 'rejected', label: 'Rejected' }
                        ]" outer-class="w-full" label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />

                        <div class="flex flex-col items-start">
                            <span class="text-sm font-medium text-white my-2 w-full">Proof of Lap</span>
                            <button v-if="racelap.image.image" @click="openProofModal" type="button"
                                class="bg-blue-600 text-white px-6 py-3 mb-4 rounded-lg hover:bg-blue-700 transition">
                                View
                            </button>
                            <span v-else class="text-gray-400">No proof available</span>
                        </div>
                    </div>

                    <!-- Column 2: Environmental Details -->
                    <div v-if="racelap.racelapWeather" class="environment">
                        <h3 class="text-lg md:text-2xl text-gray-300 font-bold mb-6">Environment Details</h3>
                        <FormKit type="select" name="daytime" label="Daytime" :options="daytimeOptions"
                            :value="racelap.racelapWeather.daytime" outer-class="w-full"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                        <FormKit type="number" name="wind_speed" label="Wind Speed (km/h)"
                            :value="getCorretFormOfWindSpeed(racelap.racelapWeather.wind_speed)"
                            validation="nullable|number|min:0|max:10|float" outer-class="w-full"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                        <FormKit type="number" name="humidity" label="Humidity (%)"
                            :value="racelap.racelapWeather.humidity.split('%')[0]"
                            validation="nullable|number|min:0|max:100" outer-class="w-full"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                        <FormKit type="select" name="precipitation" label="Precipitation"
                            :options="precipitationOptions" outer-class="w-full"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                    </div>
                    <div v-else>
                        <h3 class="text-lg md:text-2xl text-gray-300 font-bold mb-6">Environment Details</h3>
                        <h4 class="text-lg md:text-2xl text-gray-300 font-bold mb-6 text-center">No Environment Details.
                        </h4>
                    </div>
                </div>
                <h2 class="text-lg md:text-2xl text-gray-300 font-bold mt-8">User Details</h2>

                <div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-8">
                    <div class="user">
                        <FormKit type="select" name="user_id" label="User" :value="racelap.user.id"
                            :options="userOption" v-model="selectedUserID"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />
                    </div>
                    <div class="car">
                        <FormKit v-if="!racelap.car" type="select" name="car_id" label="User Car"
                            placeholder="No car given" :options="userCarsOption"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />

                        <FormKit v-else type="select" name="car_id" label="User Car" :value="racelap.car.id"
                            placeholder="Select car" :options="userCarsOption"
                            label-class="block text-sm font-medium text-white my-2"
                            input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500" />

                    </div>
                </div>
                <FormKit type="submit" label="Save Changes"
                    input-class="w-full py-3 mt-8 px-8 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-colors" />
            </FormKit>

            <!-- MODAL -->
            <div v-if="showProofModal"
                class="fixed inset-0 bg-gray-800 bg-opacity-75 backdrop-blur-sm flex items-center justify-center z-50">
                <div
                    class="bg-slate-800 rounded-lg shadow-lg max-w-3xl w-full max-h-[90vh] overflow-y-auto flex flex-col pb-6 mx-4">
                    <button @click="closeProofModal"
                        class="bg-slate-400 text-white rounded-sm hover:bg-red-700 transition ml-auto py-2 px-4">
                        X
                    </button>
                    <h3 class="text-2xl font-semibold text-center mb-6">Proof Image</h3>
                    <img :src="getImageSrc(racelap.image.image)" alt="Proof Image"
                        class="w-full max-w-md max-h-[70vh] h-auto mx-auto rounded-lg shadow-lg object-contain" />
                </div>
            </div>
        </div>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { http } from '@utils/http.mjs'
import { useToast } from 'vue-toastification'
import Loading from '@components/Loading.vue'

export default {
    data() {
        return {
            racelap: null,
            loading: true,
            showModal: false,
            showProofModal: false,
            selectedUserID: null,
            precipitationOptions: [
                { value: 'drizzle', label: 'Drizzle' },
                { value: 'rain', label: 'Rain' },
                { value: 'snow', label: 'Snow' },
                { value: 'ice pellets', label: 'Ice pellets' },
                { value: 'graupel', label: 'Graupel' },
                { value: 'hail', label: 'Hail' },
            ],
            daytimeOptions: [
                { value: 'Morning', label: 'Morning' },
                { value: 'Afternoon', label: 'Afternoon' },
                { value: 'Evening', label: 'Evening' },
                { value: 'Dusk/Dawn', label: 'Dusk/Dawn' },
            ],
        }
    },
    components: {
        BaseLayout,
        Loading
    },
    methods: {
        openProofModal() {
            this.showProofModal = true;
        },
        closeProofModal() {
            this.showProofModal = false;
        },
        OpenModal() {
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
        },
        getImageSrc(base64Image) {
            return `data:image/jpeg;base64,${base64Image}`;
        },
        async updateRacelap(formData) {
            formData.environment_details =
            {
                daytime: formData.daytime,
                wind_speed: formData.wind_speed,
                humidity: formData.humidity,
                precipitation: formData.precipitation,
            },

                delete formData.daytime
            delete formData.wind_speed
            delete formData.humidity
            delete formData.precipitation
            console.log(formData)
            try {
                const resp = await http.put(`/racelaps/${this.$route.params.id}`, formData, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem('token')}`,
                        'Content-Type': 'application/json',
                    },
                })
                useToast().success('Racelap updated successfully!')
                console.log('Updated racelap:', resp.data)
            } catch (error) {
                console.error('Error updating racelap:', error)
                useToast().error('Failed to update racelap.')
            }
        },
        getCorretFormOfWindSpeed(data) {
            if (typeof data === 'string' && data.includes('km/h')) {
                const numericValue = parseFloat(data.replace('km/h', '').trim());
                if (!isNaN(numericValue)) {
                    return numericValue;
                }
            }
            return null;
        },
    },
    computed: {
        circuitOption() {
            const circuitOptions = []
            for (const key in this.circuits) {
                const element = this.circuits[key];

                circuitOptions.push({ value: element.id, label: `${element.name} (${element.id})` })

            }
            return circuitOptions
        },
        userOption() {
            const userOptions = []
            for (const key in this.users) {
                const element = this.users[key];

                userOptions.push({ value: element.id, label: `${element.name} (${element.id})` })

            }
            return userOptions
        },
        userCarsOption() {
            const userCarsOptions = []
            const selectedUser = this.users.find(user => user.id === this.selectedUserID)
            for (const key in selectedUser.cars) {
                const element = selectedUser.cars[key];

                userCarsOptions.push({ value: element.id, label: `${element.name} (${element.id})` })

            }
            return userCarsOptions
        }
    },
    async mounted() {
        try {
            const resp = await http.get(`/racelaps/${this.$route.params.id}`)
            this.racelap = resp.data.data

            const circuitsResp = await http.get('/circuits')
            this.circuits = circuitsResp.data.data

            const userResp = await http.get(`/users?sort=name`)
            this.users = userResp.data.data
            this.selectedUserID = this.racelap.user.id

            this.loading = false
        } catch (error) {
            console.error('Error fetching circuits and racelaps:', error)
            useToast().error('Failed to load circuits and racelaps.')
        }
    }
}
</script>