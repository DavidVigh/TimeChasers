<template>
    <BaseLayout>
        <div class="p-6 flex flex-col justify-center w-full max-w-4xl mx-auto">
            <h1 class="text-4xl font-bold text-center mb-4">Add Racelap</h1>
                
            <div class="flex justify-center mb-6">
                <RouterLink :to="{ name: '/users/addEnvironmentalDetails', params: { id: $route.params.id } }"
                    class="bg-gray-600 w-fit text-center text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-gray-700 transition">
                    Switch to Environmental Details
                </RouterLink>
            </div>
            <div v-if="!loading">
                <FormKit type="form" messages-class="hidden" :actions="false" @submit="openConfirmationModal">
                    <FormKit type="hidden" name="user_id" :value="user.id" />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
                        <FormKit type="select" label="Circuit" :options="circuitOption" name="circuit_id"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            placeholder="Select a circuit" validation="required|circuit"
                            messages-class="text-red-400 text-sm mt-1" />

                        <FormKit v-if="cars && cars.length > 0" type="select" label="Car" :options="carOption"
                            name="car_id"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            placeholder="Select a car" />

                        <FormKit v-else type="select" label="Car" :options="carOption" name="car_id"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            placeholder="No cars available" disabled help-class="text-sm text-gray-250 font-thin">
                            <!-- Custom Help Slot for a RouterLink -->
                            <template #help>
                                <RouterLink
                                    :to="{ name: '/users/[id]/cars', params: { id: user.id } }"
                                    class="text-blue-600 hover:text-blue-500 hover:underline text-sm font-thin">
                                    Add your first car
                                </RouterLink>
                            </template>
                        </FormKit>
                        <FormKit type="time" label="Time" name="time" min="00:00:01" step="1"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm mt-1" help="Set the racelap's time."
                            help-class="text-sm text-gray-250 font-thin" validation="required|time" />

                        <FormKit type="date" label="Date" name="date"
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            help="Today or earlier only." help-class="text-sm text-gray-250 font-thin"
                            messages-class="text-red-400 text-sm mt-1" validation="required|date" />
                    </div>

                    <div class="flex flex-col w-full justify-center my-4 mx-auto">
                        <FormKit type="url" name="video" label="Your Lap"
                            input-class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            placeholder="https://www.youtube.com/watch?v=..." help-class="text-sm text-gray-250 font-thin mb-4"
                            help="Must be a TikTok or YouTube link." />

                        <FormKit type="file" label="Upload Verification Document" name="image"
                            help="Maximum 1 images (JPEG/PNG, max 2MB each)" accept=".jpg,.png,.jpeg"
                            validation="required|max:1" file-list-class="mt-4 mb-2 space-y-2 w-full"
                            file-item-class="grid grid-cols-[1fr_auto] items-center bg-gray-700 p-3 rounded-lg text-white w-full overflow-hidden min-w-0"
                            file-name-class="truncate text-sm min-w-0 overflow-hidden text-ellipsis whitespace-nowrap"
                            file-remove-class="text-red-400 hover:text-red-300 text-sm whitespace-nowrap px-2 overflow-hidden text-ellipsis"
                            help-class="text-gray-400 text-sm mt-2" no-files-class="hidden"
                            input-class="block w-full text-sm text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-white hover:file:bg-blue-600"
                            messages-class="text-red-400 text-sm mt-1" />
                    </div>

                    <div class="flex justify-center my-2">
                        <FormKit type="submit" label="Add Racelap"
                            input-class="w-full max-w-xs bg-blue-600 text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-blue-700 transition" />
                    </div>
                </FormKit>
            </div>
            <Loading v-else />
        </div>

        <div v-if="showModal" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-black p-6 rounded-lg shadow-lg w-1/3">
                <h2 class="text-xl font-bold mb-4">Confirm Submission</h2>
                <p>Are you sure you want to submit this racelap?</p>
                <div class="flex justify-end mt-4">
                    <button @click="submitRacelap" class="bg-blue-600 text-white px-4 py-2 rounded-lg mr-2">Yes</button>
                    <button @click="closeModal" class="bg-gray-400 text-white px-4 py-2 rounded-lg">No</button>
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
import { useToast } from "vue-toastification";
import Loading from '@components/Loading.vue'

export default {
    data() {
        return {
            circuits: [],
            cars: [],
            loading: true,
            addCircuit: null,
            showModal: false,
            pendingRacelap: null
        }
    },
    computed: {
        ...mapState(useAuthStore, ["user"]),
        circuitOption() {
            const circuitOptions = []
            for (const key in this.circuits) {
                const element = this.circuits[key];

                circuitOptions.push({ value: element.id, label: element.name })

            }
            return circuitOptions
        },
        carOption() {
            const carOptions = []
            for (const key in this.cars) {
                const element = this.cars[key];

                carOptions.push({ value: element.id, label: element.name })

            }
            return carOptions
        },
    },
    methods: {
        validateVideo(value) {
            const allowedPrefixes = [
                "https://www.tiktok.com/",
                "http://www.tiktok.com/",
                "https://tiktok.com/",
                "http://tiktok.com/",
                "https://www.youtube.com/",
                "http://www.youtube.com/",
                "https://youtu.be/",
                "http://youtu.be/"
            ];
            return allowedPrefixes.some(prefix => value.startsWith(prefix)) || "The video URL must start with a valid TikTok or YouTube link.";
        },
        openConfirmationModal(racelap) {
            this.pendingRacelap = racelap;
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
            this.pendingRacelap = null;
        },
        async submitRacelap(node) {
            this.showModal = false;

            if (this.pendingRacelap.video) {
                const isValidVideo = this.validateVideo(this.pendingRacelap.video);
                if (isValidVideo !== true) {
                    useToast().error(isValidVideo); // Show validation error as a toast
                    return;
                }
            }

            // Date validation fix
            const today = new Date();

            const racelapDate = new Date(this.pendingRacelap.date);
            const isValidDate = racelapDate <= today;

            if (!isValidDate) {
                useToast().error("The date must be in the past.");
                return;
            }

            try {
                const resp = await http.post(`/users/${this.user.id}/racelaps`, this.pendingRacelap);
                useToast().success("Racelap successfully added!");

            } catch (error) {
                console.error("Error! Could not post the racelap.", error);
            }
        },
    },
    async mounted() {
        try {
            const resp = await http.get(`/users/${this.user.id}/cars`)
            this.cars = resp.data.data.cars

            const circuitsr = await http.get(`/circuits`)

            this.circuits = circuitsr.data.data

            this.loading = false
        } catch (error) {
            console.log("Error! Could not reach the API.");

        }
    },
    components: {
        BaseLayout,
        Loading
    }
}
</script>