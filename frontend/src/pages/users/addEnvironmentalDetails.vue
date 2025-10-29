<template>
    <BaseLayout>
        <div class="px-4 sm:px-6 lg:px-8 py-6 flex flex-col justify-center w-full max-w-4xl mx-auto">
            <h1 class="text-3xl sm:text-4xl font-bold text-center mb-4">
                Add Environmental Details
            </h1>

            <div class="flex justify-center mb-6">
                <RouterLink :to="{ name: '/users/addRacelap', params: { id: $route.params.id } }"
                    class="bg-gray-600 text-white font-semibold py-2 px-6 sm:px-8 rounded-lg shadow-md hover:bg-gray-700 transition">
                    Switch to Racelap
                </RouterLink>
            </div>
            <div v-if="!loading">
                <!-- Environmental Details Form -->
            <FormKit type="form" messages-class="hidden" :actions="false" @submit="openConfirmationModal">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                    <!-- Racelap Dropdown -->
                    <FormKit v-if="!noAvailableRacelaps" type="select" label="Racelap's Name" :options="racelapOptions"
                        name="racelap_id" input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2
                        focus:ring-green-500 bg-white text-gray-900" placeholder="Select a racelap"
                        validation="required" />

                    <!-- Disabled Select if none available -->
                    <FormKit v-else type="select" label="Racelap's Name" :options="[]" name="racelap_id" disabled
                        input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-100 text-gray-500 cursor-not-allowed"
                        placeholder="Currently no available racelaps" validation="required">
                        <template #help>
                            <RouterLink :to="{ name: '/users/addRacelap', params: { id: $route.params.id } }"
                                class="text-blue-600 hover:text-blue-500 hover:underline text-sm font-thin">
                                Click here to add a new racelap
                            </RouterLink>
                        </template>
                    </FormKit>


                    <!-- Daytime Dropdown -->
                    <FormKit type="select" label="Daytime" :options="daytimeOptions" name="daytime" input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm
                          focus:ring-2 focus:ring-green-500 bg-white text-gray-900" placeholder="Select daytime"
                        validation="required" help="Please select daytime." help-class="text-sm text-gray-250 font-thin"/>

                    <!-- Wind Speed -->
                    <FormKit type="number" label="Wind Speed (km/h)" name="wind_speed" input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm
                          focus:ring-2 focus:ring-green-500 bg-white text-gray-900" placeholder="Enter wind speed"
                        validation="required|number|min:0|max:10|float" help="Must be >= 0, <= 10." help-class="text-sm text-gray-250 font-thin"/>

                    <!-- Humidity -->
                    <FormKit type="number" label="Humidity (%)" name="humidity" input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm
                          focus:ring-2 focus:ring-green-500 bg-white text-gray-900" placeholder="Enter humidity"
                        validation="required|number|min:0|max:100" help="Must be >= 0, <= 100." help-class="text-sm text-gray-250 font-thin"/>

                    <!-- Precipitation Dropdown -->
                    <FormKit type="select" label="Precipitation" :options="precipitationOptions" name="precipitation"
                        input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm
                          focus:ring-2 focus:ring-green-500 bg-white text-gray-900"
                        placeholder="Select precipitation type" validation="required" help="Please select precipitation." help-class="text-sm text-gray-250 font-thin"/>
                </div>

                <div class="flex justify-center mt-6">
                    <FormKit type="submit" label="Add Environmental Details" input-class="w-full max-w-xs bg-green-600 text-white font-semibold py-2 px-8 rounded-lg
                          shadow-md hover:bg-green-700 transition" />
                </div>
            </FormKit>
            </div>
            <Loading v-else />
        </div>

        <!-- Confirmation Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-black p-6 rounded-lg shadow-lg w-11/12 sm:w-2/3 md:w-1/3">
                <h2 class="text-xl font-bold mb-4">Confirm Submission</h2>
                <p>Are you sure you want to submit these environmental details?</p>
                <div class="flex justify-end mt-4">
                    <button @click="submitEnvironmentalDetails"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg mr-2">
                        Yes
                    </button>
                    <button @click="closeModal" class="bg-gray-400 text-white px-4 py-2 rounded-lg">
                        No
                    </button>
                </div>
            </div>
        </div>
    </BaseLayout>
</template>


<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { http } from '@utils/http.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { mapState } from 'pinia'
import { useToast } from "vue-toastification"
import Loading from '@components/Loading.vue'

export default {
    data() {
        return {
            loading: true,
            racelapOptions: [],
            noAvailableRacelaps: false,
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
            showModal: false,
            pendingDetails: null,
        }
    },
    computed: {
        ...mapState(useAuthStore, ["user"]),
    },
    methods: {
        openConfirmationModal(node) {

            this.pendingDetails = node
            this.showModal = true
        },
        closeModal() {
            this.showModal = false
            this.pendingDetails = null
        },
        async getRacelaps() {
            try {
                const racelapResp = await http.get(`/users/${this.user.id}/pending-racelaps`);
                
                const filteredRacelaps = racelapResp.data.data.filter(
                    racelap => racelap.racelapWeather == null
                );

                this.racelapOptions = filteredRacelaps.map(racelap => ({
                    value: racelap.id,
                    label: `${racelap.time} - ${racelap.date}`,
                }));

                this.noAvailableRacelaps = this.racelapOptions.length === 0;
                this.loading = false;
            } catch (error) {
                console.error("Error fetching racelaps:", error);
                useToast().error("Failed to load racelap options.");
            }
        },
        async submitEnvironmentalDetails() {
            try {
                const resp = await http.post(`/racelaps/${this.pendingDetails.racelap_id}/weather`, this.pendingDetails);
                useToast().success("Environmental details successfully added!");
                this.closeModal(); // Close the modal after successful submission

                this.getRacelaps();

            } catch (error) {
                if (error.response && error.response.data.errors) {
                    useToast().error("Validation errors occurred.");
                }
                console.error("Error! Could not post the environmental details:", error);
                useToast().error("Failed to add environmental details.");
            }
        }

    },
    async mounted() {
        this.getRacelaps();
    },
    components: {
        BaseLayout,
        Loading
    },
};
</script>