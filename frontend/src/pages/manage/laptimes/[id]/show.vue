<template>
    <BaseLayout>
        <Loading v-if="loading" />
        <div v-else class="container mx-auto px-4">
            <h1 class="text-4xl font-semibold text-center mt-4">Racelap</h1>

            <div class="flex flex-wrap flex-col md:flex-row justify-center gap-8 mt-6">
                <!-- Racelap Details -->
                <div class="flex flex-col bg-slate-800 p-8 rounded-lg shadow-md w-full md:w-1/3 my-auto">
                    <h2 class="text-2xl md:text-3xl lg:text-4xl pb-2 font-semibold text-center my-auto">
                        Racelap Details
                    </h2>

                    <ul class="text-sm md:text-lg lg:text-xl w-full space-y-2 my-auto">
                        <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                            <span class="font-semibold">Circuit: </span>
                            <span class="truncate overflow-x-auto">{{ racelap.circuit.name }}</span>
                        </li>
                        <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                            <span class="font-semibold">Racelap ID:</span>
                            <span class="truncate overflow-x-auto my-auto">{{ racelap.id }}</span>
                        </li>
                        <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                            <span class="font-semibold">Time:</span>
                            <span class="truncate overflow-x-auto">{{ racelap.time }}</span>
                        </li>
                        <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                            <span class="font-semibold">Date:</span>
                            <span class="truncate overflow-x-auto">{{ racelap.date }}</span>
                        </li>
                        <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                            <span class="font-semibold">Video:</span>
                            <span v-if="!racelap.video">N/A</span>
                            <span v-else><a target="_blank"
                                    class="text-blue-500 underline hover:text-blue-800 visited:text-[#d19eec] transition"
                                    :href="racelap.video">link</a></span>
                        </li>
                        <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                            <span class="font-semibold">Status:</span>
                            <span class="truncate overflow-x-auto">{{ racelap.status }}</span>
                        </li>
                        <li class="grid grid-cols-2 border-b-2 border-slate-600">
                            <span class="font-semibold">Proof:</span>
                            <span>
                                <button v-if="racelap.image.image" @click="openModal"
                                    class="bg-blue-600 text-white px-4 mb-2 rounded-lg hover:bg-blue-700 transition">
                                    View
                                </button>
                                <span v-else>No proof available</span>
                            </span>
                        </li>
                    </ul>
                </div>

                <!-- Environment Details -->
                <div class="flex flex-col bg-slate-800 p-8 rounded-lg shadow-md w-full md:w-1/3">
                    <div class="my-auto">
                        <h2 class="text-2xl md:text-3xl lg:text-4xl pb-2 font-semibold text-center">
                            Environment Details
                        </h2>
                        <p v-if="!racelap.racelapWeather" class="text-lg md:text-2xl text-center">
                            No weather data available.
                        </p>
                        <ul v-else class="text-sm md:text-lg lg:text-xl w-full space-y-2">
                            <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2"><span
                                    class="font-semibold">Daytime: </span>
                                <span>{{ racelap.racelapWeather.daytime }}</span>
                            </li>
                            <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2"><span
                                    class="font-semibold">Wind speed: </span>
                                <span class="my-auto">{{
                                    racelap.racelapWeather.wind_speed }}</span>
                            </li>
                            <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2"><span
                                    class="font-semibold">Humidity: </span>
                                <span>{{ racelap.racelapWeather.humidity
                                    }}</span>
                            </li>
                            <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2"><span
                                    class="font-semibold truncate overflow-x-auto">Precipitation: </span>
                                <span>{{
                                    racelap.racelapWeather.precipitation }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!--User Details-->
                <div class="flex flex-col bg-slate-800 p-8 rounded-lg shadow-md w-full md:w-1/3">
                    <h2 class="text-2xl md:text-3xl lg:text-4xl pb-2 font-semibold text-center my-auto">
                        User Details
                    </h2>
                    <ul class="text-sm md:text-lg lg:text-xl w-full space-y-2 my-auto">
                        <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                            <span class="font-semibold">Name: </span>
                            <span class="truncate overflow-x-auto">{{ racelap.user.name }}</span>
                        </li>
                        <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                            <span class="font-semibold">User ID:</span>
                            <span>{{ racelap.user.id }}</span>
                        </li>
                        <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                            <span class="font-semibold">Role:</span>
                            <span>{{ racelap.user.role }}</span>
                        </li>
                    </ul>
                    <RouterLink :to="{ name: '/users/[id]/', params: { id: racelap.user.id } }"
                        class="mt-4 block text-center text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 w-1/2 md:w-full xl:w-2/3 mx-auto">
                        Show user
                    </RouterLink>
                </div>

                <!-- Car Details -->
                <div class="flex flex-col bg-slate-800 p-8 rounded-lg shadow-md w-full md:w-1/3">
                    <h2 class="text-2xl md:text-3xl lg:text-4xl pb-2 font-semibold text-center my-auto">
                        Car Details
                    </h2>
                    <div class="my-auto">
                        <p v-if="!racelap.car" class="text-lg md:text-2xl text-center">
                            No car data available.
                        </p>
                        <ul v-else class="text-sm md:text-lg lg:text-xl w-full space-y-2 my-auto">
                            <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                                <span class="font-semibold">Name: </span>
                                <span>{{ racelap.car.name }}</span>
                            </li>
                            <li class="grid grid-cols-2 border-b-2 border-slate-600 pb-2">
                                <span class="font-semibold">Car ID:</span>
                                <span>{{ racelap.car.id }}</span>
                            </li>
                        </ul>

                        <RouterLink :to="{ name: '/users/[id]/cars', params: { id: racelap.user.id } }"
                            class="mt-4 block text-center text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 w-1/2 md:w-full xl:w-2/3 mx-auto">
                            Show user cars
                        </RouterLink>
                    </div>

                </div>
            </div>
            <div class="flex my-6">
                <button @click="updateRacelapStatus('rejected')"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition w-32 mx-auto">
                    Reject
                </button>
                <button @click="updateRacelapStatus('approved')"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition w-32 mx-auto">
                    Approve
                </button>
            </div>
        </div>

        <!-- MODAL -->
        <div v-if="showModal"
            class="fixed inset-0 bg-gray-800 bg-opacity-75 backdrop-blur-sm flex items-center justify-center z-50">
            <div
                class="bg-slate-800 rounded-lg shadow-lg max-w-3xl w-full max-h-[90vh] overflow-y-auto flex flex-col pb-6 mx-4">
                <button @click="closeModal"
                    class="bg-slate-400 text-white rounded-sm hover:bg-red-700 transition ml-auto py-2 px-4">
                    X
                </button>
                <h3 class="text-2xl font-semibold text-center mb-6">Proof Image</h3>
                <img :src="getImageSrc(racelap.image.image)" alt="Proof Image"
                    class="w-full max-w-md max-h-[70vh] h-auto mx-auto rounded-lg shadow-lg object-contain" />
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
            showModal: false
        }
    },
    components: {
        BaseLayout,
        Loading
    },
    methods: {
        openModal() {
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
        },
        getImageSrc(base64Image) {
            return `data:image/jpeg;base64,${base64Image}`;
        }, async updateRacelapStatus(status) {
            try {
                const resp = await http.put(
                    `racelaps/${this.$route.params.id}/status`,
                    { status },
                    {
                        headers: {
                            'Content-Type': 'application/json',
                            Authorization: `Bearer ${localStorage.getItem('token')}`,
                        }
                    }
                );
                useToast().success(`Racelap ${status} successfully.`);
                this.$router.push('/manage/laptimes/pending');
            } catch (error) {
                console.error(`Error updating racelap to ${status}:`, error.response?.data || error);
                useToast().error(`Failed to ${status} racelap.`);
            }
        }
    },
    async mounted() {
        try {
            const resp = await http.get(`racelaps/${this.$route.params.id}`)
            this.racelap = resp.data.data

            this.loading = false
        }
        catch (error) {
            console.error('Error fetching circuits and racelaps:', error)
            useToast().error('Failed to load racelap.')
        }
    }

}
</script>