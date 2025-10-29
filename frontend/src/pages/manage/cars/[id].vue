<template>
    <BaseLayout>
      <div v-if="!loading" class="mx-3">

          <h1 class="text-2xl md:text-5xl text-gray-300 font-bold my-8 text-center">
            Car Manage
          </h1>
  
          <div class="ml-8 my-10">
              <RouterLink to="/manage/cars"
                class="px-4 py-2 bg-gray-700 font-bold text-white rounded-lg hover:bg-gray-800">
                ← Back to Car Manage
              </RouterLink>
          </div>
          <div class="max-w-5xl mx-auto mb-5">
            <FormKit 
              type="form"
              :actions="false"
              @submit="changeCar"
              class="max-w-[700px] mx-auto"
              messages-class="hidden"
            >
              <FormKit
                type="select"
                name="user_id"
                label="Owner"
                validation="required"
                :options="userOption"
                :value="car?.user?.id"
                outer-class="w-full"
                label-class="block text-sm font-medium text-white my-2"
                input-class="w-full text-center px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                messages-class="text-red-400 text-sm mt-1"
              />
    
              <div class="grid md:grid-cols-2 gap-6">
                <FormKit
                  type="text"
                  name="name"
                  label="Name"
                  validation="required"
                  :value="car?.name"
                  outer-class="w-full"
                  label-class="block text-sm font-medium text-white my-2"
                  input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                  messages-class="text-red-400 text-sm mt-1"
                />
    
                <FormKit
                  type="select"
                  name="gearbox"
                  label="Gearbox"
                  validation="required"
                  :options="['Manual', 'Automatic']"
                  :value="car?.gearbox"
                  outer-class="w-full"
                  label-class="block text-sm font-medium text-white my-2"
                  input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                  messages-class="text-red-400 text-sm mt-1"
                />
              </div>

              <div class="grid md:grid-cols-2 gap-6">
                <FormKit
                  type="select"
                  name="fuel_type"
                  label="Fuel Type"
                  validation="required"
                  :options="['Petrol', 'Diesel', 'Electric', 'Hybrid']"
                  :value="car?.fuel_type"
                  outer-class="w-full"
                  label-class="block text-sm font-medium text-white my-2"
                  input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                  messages-class="text-red-400 text-sm mt-1"
                />

                <FormKit type="select" name="drivetrain" label="Drivetrain" validation="required" placeholder=" "
                  :options="['FWD', 'RWD', 'AWD', '4WD']"
                  :value="car?.drivetrain"
                  outer-class="w-full"
                  label-class="block text-sm font-medium text-white my-2"
                  input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                  messages-class="text-red-400 text-sm mt-1"
                />
              </div>

              <div class="grid md:grid-cols-2 gap-6">

                <FormKit
                  type="number"
                  name="power_hp"
                  label="Power (HP)"
                  validation="required|number|min:0|max:5000"
                  :value="car?.power_hp"
                  outer-class="w-full"
                  label-class="block text-sm font-medium text-white my-2"
                  input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                  messages-class="text-red-400 text-sm mt-1"
                />
    
                <FormKit
                  type="number"
                  name="weight"
                  label="Weight (kg)"
                  validation="required|number|min:0|max:50000"
                  :value="car?.weight"
                  outer-class="w-full"
                  label-class="block text-sm font-medium text-white my-2"
                  input-class="w-full px-6 py-3 border border-gray-600 rounded-xl bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                  messages-class="text-red-400 text-sm mt-1"
                />
              </div>
    
              <div v-if="car != null && car.images.length" class="w-full my-1">
                <h4 class="text-white mb-2 font-medium">Existing Images</h4>
                <div class="grid grid-cols-3 gap-3">
                  <div v-for="image of car.images" :key="image.id"
                    class="relative aspect-video bg-gray-700 rounded-lg overflow-hidden">
                    <img :src="`data:${image.type};base64,${image.image}`"
                      class="w-full h-full object-contain p-1">
                                          
                    <button type="button" 
                      @click="showImageDelConfModal = true; delImage = image"
                      class="absolute top-1 right-1 p-2 bg-red-500/80 hover:bg-red-600 rounded-full">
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
                label-class="block text-sm font-medium text-white my-2"
                file-list-class="mt-4 mb-2 space-y-2 w-full"
                file-item-class="grid grid-cols-[1fr_auto] items-center bg-gray-700 p-3 rounded-lg text-white w-full overflow-hidden min-w-0"
                file-name-class="truncate text-sm min-w-0 overflow-hidden text-ellipsis whitespace-nowrap"
                file-remove-class="text-red-400 hover:text-red-300 text-sm whitespace-nowrap px-2 overflow-hidden text-ellipsis"
                help-class="text-gray-400 text-sm mt-2"
                no-files-class="hidden"
                input-class="block w-full text-sm text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-white hover:file:bg-blue-600 my-2"
                messages-class="text-red-400 text-sm mt-1"
                message-class="text-red-400"
              />

              <div class="mt-4">
                <FormKit
                type="submit"
                label="Save Changes"
                input-class="w-full py-3 px-8 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-colors"
              />
              </div>
            </FormKit>
          </div>
      </div>
      <Loading v-else />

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
import {http} from '@utils/http.mjs'
import { useToast } from 'vue-toastification'
import Loading from '@components/Loading.vue'
import ConfirmModal from '@components/ConfirmModal.vue'

export default {
  data() {
    return {
      car: null,
      users: [],
      loading: true,
      showImageDelConfModal: false,
      delImage: null
    }
  },
  components: {
    BaseLayout,
    Loading,
    ConfirmModal
  },
  async mounted() {
    try {
      const carResp = await http.get(`/cars/${this.$route.params.id}`)
      this.car = carResp.data.data

      const usersResp = await http.get('/users?sort=name')
      this.users = usersResp.data.data

      this.loading = false
    } catch{
      console.error('Error loading car')
    }
  },
  computed:{
    userOption() {
        const userOptions = []
        for (const key in this.users) {
            const element = this.users[key];

            userOptions.push({ value: element.id, label: `${element.name} (${element.id})` })

        }
        return userOptions
    }
  },
  methods: {
    async deleteImage(imageId) { 
      try {
        await http.delete(`/carimages/${imageId}`, {
          headers: {
            Authorization: `Bearer ${localStorage.getItem('token')}`,
          },
        });
        this.car.images = this.car.images.filter(image => image.id !== imageId);
                
        useToast().success("Image deleted successfully!");
      } catch (error) {
        console.error("Error! Could not delete the image.");
      }
    },
    async changeCar(car,node){
      car.power_kw = Math.round(car.power_hp * 0.7457)
      try {
        const resp = await http.post(`/cars/${this.car.id}?_method=PUT`, car, {
          headers: {
            Authorization: `Bearer ${localStorage.getItem('token')}`,
          },
        })
        this.car = resp.data.data
        useToast().success("Car successfully updated!");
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
        useToast().error("Error! Could not edit the car.");
        console.error("Error! Could not edit the car.");
      }
    }
  }
}
</script>