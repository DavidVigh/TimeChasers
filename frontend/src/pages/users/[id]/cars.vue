<template>
    <BaseLayout>
        <div v-if="!loading" class="my-10">
            <h1 class="text-5xl mt-5 text-center font-bold">{{ userWithCars.name }}'s cars</h1>

            <div class="ml-8 my-10">
                <RouterLink :to="{ name: '/users/[id]/', params: { id: userWithCars.id } }"
                    class="px-4 py-2 bg-gray-700 font-bold text-white rounded-lg hover:bg-gray-800">
                    ← Back to Profile
                </RouterLink>
            </div>

            <div class="text-center mt-6">
                <button v-if="isLoggedUser" @click="openModal('add',null)"
                    class="px-5 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700">
                    + Add new car
                </button>
            </div>

            <section v-if="paginatedCars.length > 0" class="mt-10 mx-3">
                <div class="mt-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    <div v-for="car in paginatedCars" :key="car.id"
                        class="p-6 md:p-8 bg-gray-800 text-white rounded-xl shadow-lg flex flex-col items-center w-full max-w-md sm:max-w-lg lg:max-w-2xl mx-auto">
                        
                        <div class="w-full mb-3 md:mb-0 md:min-h-[6.5rem]">
                            <h3 class="text-2xl sm:text-3xl font-bold text-center break-words line-clamp-2 leading-tight overflow-hidden">
                                {{ car.name }}
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full text-base sm:text-lg">
                            <ul class="space-y-4">
                                <li class="flex justify-between border-b border-gray-600 pb-2">
                                    <span class="font-semibold">Gearbox:</span> 
                                    <span class="text-right">{{ car.gearbox }}</span>
                                </li>
                                <li class="flex justify-between border-b border-gray-600 pb-2">
                                    <span class="font-semibold">Fuel:</span> 
                                    <span class="text-right">{{ car.fuel_type }}</span>
                                </li>
                                <li class="flex justify-between border-b border-gray-600 pb-2">
                                    <span class="font-semibold">Weight:</span> 
                                    <span class="text-right">{{ car.weight }} kg</span>
                                </li>
                            </ul>
                            <ul class="space-y-4">
                                <li class="flex justify-between border-b border-gray-600 pb-2">
                                    <span class="font-semibold">Power:</span> 
                                    <span class="text-right md:hidden">{{ car.power_kw }} kW / {{ car.power_hp }} HP</span>
                                    <div class="hidden md:flex flex-col  items-end -mt-5 text-base">
                                        <span>{{ car.power_hp }} HP</span>
                                        <span>{{ car.power_kw }} KW</span>
                                    </div>
                                </li>
                                <li class="flex justify-between border-b border-gray-600 pb-2">
                                    <span class="font-semibold">Drivetrain:</span> 
                                    <span class="text-right">{{ car.drivetrain }}</span>
                                </li>
                                <li class="flex justify-end">
                                    <button 
                                        v-if="car.images.length"
                                        @click="openImageModal(car)"
                                        class="text-blue-400 hover:text-blue-300 transition-colors"
                                    >
                                        View Image(s)
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div v-if="isLoggedUser" class="mt-4">
                            <button @click="openModal('edit',car)" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 mr-2">
                                Modify
                            </button>
                            <button @click="showDelConfModal = true; delCar = car" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>

                <div v-if="userWithCars.cars.length > 6" class="flex justify-center mt-6">
                    <button @click="updatePage(currentPage - 1)" :disabled="currentPage === 1"
                        class="px-4 py-2 mx-2 bg-gray-700 enabled:hover:bg-gray-800 text-white rounded-lg">
                        Previous
                    </button>
                    <span class="px-4 py-2 bg-gray-600 text-white rounded-lg">{{ currentPage }}</span>
                    <button @click="updatePage(currentPage + 1)" :disabled="currentPage * perPage >= userWithCars.cars.length"
                        class="px-4 py-2 mx-2 bg-gray-700 enabled:hover:bg-gray-800 text-white rounded-lg">
                        Next
                    </button>
                </div>
            </section>

            <div v-else class="text-center mt-10">
                <p class="text-2xl text-white">No cars available.</p>
            </div>
        </div>
        <Loading v-else/>

        <div v-if="isAddModModalOpen"
            class="fixed inset-0 z-50 flex justify-center items-center bg-opacity-50 bg-black/75 backdrop-blur-sm">
            <div class="relative p-6 w-full max-w-md bg-gray-800 rounded-2xl shadow-xl max-h-[90vh] flex flex-col">
                <div class="flex items-center justify-between p-4 border-b border-gray-300 shrink-0">
                    <h3 class="text-2xl font-semibold text-white w-full">
                        {{ editCar ? 'Modify Car' : 'Add New Car' }}
                    </h3>
                    <button type="button" class="absolute right-4 top-4 text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-full w-8 h-8 flex justify-center items-center"
                        @click="closeModal">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                    </button>
                </div>

                <div class="p-6 flex-1 overflow-y-auto">
                    <FormKit type="form" @submit="submitCar" :actions="false" 
                        class="flex flex-col gap-6 items-center text-center w-full"
                        messages-class="hidden">

                        <FormKit type="text" name="name" label="Name" validation="required" 
                            :value="editCar ? editCar.name : ''"
                            outer-class="w-full" 
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            messages-class="text-red-400 text-sm mt-1"
                            message-class="text-red-400" />

                        <FormKit type="select" name="gearbox" label="Gearbox" validation="required" placeholder=" "
                            :value="editCar ? editCar.gearbox : ''"
                            :options="['Manual', 'Automatic']"
                            outer-class="w-full" 
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900" 
                            messages-class="text-red-400 text-sm mt-1"
                            message-class="text-red-400"/>

                        <FormKit type="select" name="fuel_type" label="Fuel" validation="required" placeholder=" "
                            :value="editCar ? editCar.fuel_type : ''"
                            :options="['Petrol', 'Diesel', 'Electric', 'Hybrid']"
                            outer-class="w-full" 
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900" 
                            messages-class="text-red-400 text-sm mt-1"
                            message-class="text-red-400"/>

                        <FormKit type="number" name="weight" label="Weight (kg)" validation="required|number|min:0|max:50000"
                            :value="editCar ? editCar.weight : ''" 
                            outer-class="w-full" 
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900" 
                            messages-class="text-red-400 text-sm mt-1"
                            message-class="text-red-400"/>

                        <FormKit type="number" name="power_hp" label="Power (HP)" validation="required|number|min:0|max:5000" 
                            :value="editCar ? editCar.power_hp : ''"
                            outer-class="w-full" 
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900" 
                            messages-class="text-red-400 text-sm mt-1"
                            message-class="text-red-400"/>

                        <FormKit type="select" name="drivetrain" label="Drivetrain" validation="required" placeholder=" "
                            :value="editCar ? editCar.drivetrain : ''" 
                            :options="['FWD', 'RWD', 'AWD', '4WD']"
                            value="4WD"
                            outer-class="w-full" 
                            input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900" 
                            messages-class="text-red-400 text-sm mt-1"
                            message-class="text-red-400"/>

                            <div v-if="editCar != null && editCar.images.length" class="w-full my-1">
                                <h4 class="text-white mb-2">Existing Images</h4>
                                <div class="grid grid-cols-2 gap-2">
                                    <div v-for="image of editCar.images" :key="image.id"
                                        class="relative aspect-video bg-gray-700 rounded-lg overflow-hidden">
                                        <img :src="`data:${image.type};base64,${image.image}`"
                                            class="w-full h-full object-contain p-1">
                                        
                                        <button type="button" 
                                            @click="showImageDelConfModal = true; delImage = image"
                                            class="absolute top-1 right-1 p-1 bg-red-500/80 hover:bg-red-600 rounded-full">
                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                        <FormKit
                            type="file"
                            label="Images (Optional)"
                            name="images"
                            multiple="true"
                            help="Maximum 6 images (JPEG/PNG, max 2MB each)"
                            accept=".jpg,.png,.jpeg"
                            validation="max:6"
                            file-list-class="mt-4 mb-2 space-y-2 w-full"
                            file-item-class="grid grid-cols-[1fr_auto] items-center bg-gray-700 p-3 rounded-lg text-white w-full overflow-hidden min-w-0"
                            file-name-class="truncate text-sm min-w-0 overflow-hidden text-ellipsis whitespace-nowrap"
                            file-remove-class="text-red-400 hover:text-red-300 text-sm whitespace-nowrap px-2 overflow-hidden text-ellipsis"
                            help-class="text-gray-400 text-sm mt-2"
                            no-files-class="hidden"
                            input-class="block w-full text-sm text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-white hover:file:bg-blue-600"
                            messages-class="text-red-400 text-sm mt-1"
                            message-class="text-red-400"
                        />

                        <div class="flex justify-center mt-8">
                            <FormKit type="submit" :label="editCar ? 'Modify Car' : 'Add New Car'" 
                                input-class="w-full max-w-xs bg-blue-600 text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-blue-700 transition" />
                        </div>
                    </FormKit>
                </div>
            </div>
        </div>
        <div v-if="isImageModalOpen" class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-start justify-center p-4 overflow-y-auto">
            <div class="bg-gray-800 rounded-xl w-full max-w-6xl mx-auto mt-20 mb-8 p-6 sm:p-8 relative">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">{{imagesCar.name}} Image Gallery</h3>

                    <button type="button" class="absolute right-4 top-4 text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-full w-8 h-8 flex justify-center items-center"
                        @click="closeImageModal" >
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    <div 
                        v-for="image of imagesCar.images" 
                        :key="image.id"
                        class="group relative aspect-[4/3] overflow-hidden rounded-lg bg-gray-900"
                    >
                        <img 
                            :src="`data:${image.type};base64,${image.image}`"
                            class="w-full h-full object-contain p-2"
                            alt="Car image"
                        >
                    </div>
                </div>
            </div>
        </div>

        <ConfirmModal
            v-model:show="showDelConfModal"
            title="Delete Car Confirmation"
            confirm-text="Delete"
            cancel-text="Cancel"
            @confirm="deleteCar(delCar.id)"
            @cancel="delCar = null"
            :message="`Are you sure you want to delete the ${delCar?.name}?`"
        />

        <ConfirmModal
            v-model:show="showImageDelConfModal"
            title="Delete Image Confirmation"
            confirm-text="Delete"
            cancel-text="Cancel"
            @confirm="deleteImage(delImage.id)"
            @cancel="delImage = null"
            :message="`Are you sure you want to delete this image?`"
        />
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { http } from '@utils/http.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { mapState } from 'pinia'
import { useToast } from "vue-toastification";
import Loading from '@components/Loading.vue'
import ConfirmModal from '@components/ConfirmModal.vue'

export default{
    data(){
        return{
            userWithCars: null,
            loading: true,
            currentPage: 1,
            perPage: 6,
            isAddModModalOpen: false,
            editCar: null,
            isImageModalOpen: false,
            imagesCar: null,
            showDelConfModal: false,
            delCar: null,
            showImageDelConfModal: false,
            delImage: null,
        }
    },
    components:{
        BaseLayout,
        Loading,
        ConfirmModal
    },
    methods:{
        updatePage(newPage) {
            if (newPage >= 1 && newPage <= Math.ceil(this.userWithCars.cars.length / this.perPage)) {
                this.currentPage = newPage;
            }
        },
        async deleteCar(carId) {
            try {
                await http.delete(`/cars/${carId}`, {
                    headers: {
                    Authorization: `Bearer ${localStorage.getItem('token')}`,
                    },
                });
                this.userWithCars.cars = this.userWithCars.cars.filter(car => car.id !== carId);
            } catch (error) {
                console.error("Error! Could not delete the car.");
            }
        },
        openModal(type, car){
            this.isAddModModalOpen = true
            if(type == "edit"){
                this.editCar = car
            }
        },
        closeModal(){
            this.isAddModModalOpen = false
            this.editCar = null
        },
        async submitCar(car, node){
            car.power_kw = Math.round(car.power_hp * 0.7457)
            if(this.editCar){
                try {
                    const resp = await http.post(`/cars/${this.editCar.id}?_method=PUT`, car ,{
                        headers: {
                          Authorization: `Bearer ${localStorage.getItem('token')}`,
                        },
                    })
                    const indx = this.userWithCars.cars.findIndex(x => x.id === resp.data.data.id)
                    this.userWithCars.cars.splice(indx,1,resp.data.data)
                    useToast().success("Car successfully updated!");
                    this.closeModal()
                } catch (error) {
                    const images = []
                    for (const key in error.response.data.errors) {
                        if (/^images\.\d+\.file$/.test(key)) {
                            images.push(...error.response.data.errors[key])
                        }
                    }
                    if(error.response.data.errors.images == null){
                        error.response.data.errors.images = images
                    } else {
                        error.response.data.errors.images.push(...images)
                    }
                    node.setErrors(
                        error.response.data.errors
                    )
                    console.error("Error! Could not edit the car.");
                }
            } else {
                car.user_id = this.userWithCars.id
                try {
                    const resp = await http.post('/cars', car, {
                        headers: {
                            Authorization: `Bearer ${localStorage.getItem('token')}`,
                        },
                    })
                    this.userWithCars.cars.push(resp.data.data)
                    useToast().success("Car successfully added!")
                    this.closeModal()
                } catch (error) {
                    const images = []
                    for (const key in error.response.data.errors) {
                        if (/^images\.\d+\.file$/.test(key)) {
                            images.push(...error.response.data.errors[key])
                        }
                    }
                    if(error.response.data.errors.images == null){
                        error.response.data.errors.images = images
                    } else {
                        error.response.data.errors.images.push(...images)
                    }
                    node.setErrors(
                        error.response.data.errors
                    )   
                    console.error("Error! Could not post the car.");
                }
            }
        },
        openImageModal(car) {
            this.imagesCar = car
            this.isImageModalOpen = true
        },
        closeImageModal(){
            this.isImageModalOpen = false
            this.imagesCar = null
        },
        async deleteImage(imageId) {            
            try {
                await http.delete(`/carimages/${imageId}`, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem('token')}`,
                    },
                });
                this.editCar.images = this.editCar.images.filter(image => image.id !== imageId);
                
                useToast().success("Image deleted successfully!");
            } catch (error) {
                console.error("Error! Could not delete the image.");
            }
        },
    },
    computed: {
        paginatedCars() {
            if (!this.userWithCars?.cars) return [];
            if ((this.currentPage - 1) * this.perPage >= this.userWithCars.cars.length && this.userWithCars.cars.length != 0) this.currentPage -= 1;
            const start = (this.currentPage - 1) * this.perPage;
            return this.userWithCars.cars.slice(start, start + this.perPage);
        },
        ...mapState(useAuthStore, ["user"]),
        isLoggedUser(){
            return this.user != null && this.userWithCars.id == this.user.id
        }
    },
    async mounted(){
        try {
        const resp = await http.get(`/users/${this.$route.params.id}/cars`)
        this.userWithCars = resp.data.data
        this.loading = false
        } catch {
            console.log("Error! Could not reach the API.")
        }
    }
}
</script>