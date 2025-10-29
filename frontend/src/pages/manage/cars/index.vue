<template>
    <BaseLayout>
        <h1 class="text-2xl md:text-4xl mt-5 text-center font-bold"> Manage Cars</h1>
  
        <div class="ml-8 my-10">
          <RouterLink to="/manage"
            class="px-4 py-2 bg-gray-700 font-bold text-white rounded-lg hover:bg-gray-800">
            ← Back to Manage Menu
          </RouterLink>
        </div>

        <FormKit
            type="form"
            @submit="filterCars"
            :actions="false"
            ref="carForm"
            messages-class="hidden"
        >
            <div class="flex flex-wrap items-end gap-4 px-8 mt-6">
                <FormKit
                    type="number"
                    name="id"
                    label="Car ID"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                    min="1"
                />

                <FormKit
                    type="text"
                    name="name"
                    label="Car Name"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                />

                <FormKit
                    type="text"
                    name="owner_name"
                    label="Owner's Name"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                />

                <div class="flex-shrink-0 flex gap-3 justify-center pb-0.5">
                    <FormKit 
                        type="submit" 
                        label="Apply Filters"
                        input-class=" bg-blue-500 text-white px-10 py-2 rounded hover:bg-blue-600 cursor-pointer transition-all text-sm whitespace-nowrap"
                    />
                    <FormKit
                        type="button"
                        @click="resetFilter"
                        label="Reset"
                        input-class="bg-gray-500 text-white px-7 py-2 rounded hover:bg-gray-600 transition-all text-sm whitespace-nowrap"
                    />
                </div>
            </div>
        </FormKit>
        
        <div v-if="!loading" class="px-4">
            <table
              v-if="cars.length !== 0"
              class="w-full my-6 rounded-lg border border-slate-500 border-collapse"
            >
              <thead>
                <tr class="text-left text-sm md:text-lg bg-slate-700">
                  <th class="px-2 md:px-4 py-2 border-b-2 border-slate-500 text-center">ID</th>
                  <th class="px-2 md:px-4 py-2 border-b-2 border-slate-500">Car's Name</th>
                  <th class="px-2 md:px-4 py-2 border-b-2 border-slate-500">Owner's Name</th>
                  <th class="px-2 md:px-4 py-2 border-b-2 border-slate-500">Gearbox</th>
                  <th
                    class="px-2 md:px-4 py-2 border-b-2 border-slate-500 hidden md:table-cell"
                  >
                    Fuel Type
                  </th>
                  <th class="px-2 md:px-4 py-2 border-b-2 border-slate-500 text-center">
                    Action
                  </th>
                </tr>
              </thead>
              <tbody class="text-black">
                <tr
                  v-for="car in cars"
                  :key="car.id"
                  class="odd:bg-gray-100 even:bg-white border-b border-slate-300 text-sm"
                >
                  <td class="px-2 md:px-4 py-2 text-center font-medium">
                    {{ car.id }}
                  </td>
                  <td class="px-2 md:px-4 py-2 text-left font-medium">
                    {{ car.name }}
                  </td>
                  <td class="px-2 md:px-4 py-2 text-left font-medium">
                    {{ car.user.name }}
                  </td>
                  <td class="px-2 md:px-4 py-2 text-left">
                    {{ car.gearbox }}
                  </td>
                  <td class="px-2 md:px-4 py-2 text-left hidden md:table-cell">
                    {{ car.fuel_type }}
                  </td>
                  <td class="px-2 md:px-4 py-2 text-center">
                    <div
                      class="flex flex-col lg:flex-row gap-2 items-center justify-center"
                    >
                      <RouterLink
                        :to="{ name: '/manage/cars/[id]', params: { id: car.id } }"
                        class="text-white bg-green-600 hover:bg-green-700 px-3 md:px-6 py-2 md:py-2.5 rounded-lg text-xs md:text-sm transition-all"
                      >
                        Manage
                      </RouterLink>
                      <button
                        @click="showDelConfModal = true; delCar = car"
                        class="text-white bg-red-400 hover:bg-red-500 px-3 md:px-5 py-2 md:py-2.5 rounded-lg text-xs md:text-sm transition-all"
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
            <div v-else class="text-center mt-5">
                <p class="text-2xl">No cars found.</p>
            </div>
        </div>
        <Loading v-else />
        
        <ConfirmModal
          v-model:show="showDelConfModal"
          title="Delete Car Confirmation"
          confirm-text="Delete"
          cancel-text="Cancel"
          @confirm="deleteCar(delCar.id)"
          @cancel="delCar = null"
          :message="`Are you sure you want to delete the ${delCar?.name} owned by ${delCar?.user?.name}?`"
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
    data(){
      return{
        cars: [],
        loading: true,
        showDelConfModal: false,
        delCar: null
      }
    },
    components: {
      BaseLayout,
      Loading,
      ConfirmModal
    },
    methods:{
      async deleteCar(id){
        try {
          await http.delete(`/cars/${id}`, {
            headers: {
              Authorization: `Bearer ${localStorage.getItem('token')}`,
            },
          })
          this.cars = this.cars.filter(car => car.id != id)
          useToast().success("Car deleted successfully!");
        } catch (error){
          console.error('Error deleting car')
          useToast().error("Error deleting car!");
        }
      },
      async filterCars(data){
        this.loading = true
        try {
          const resp = await http.get('/cars', {params: data})
          this.cars = resp.data.data
          this.loading = false
        } catch {
          console.error('Error fetching cars')
        }
      },
      async resetFilter(){
        this.loading = true
        try {
          const resp = await http.get('/cars')
          this.cars = resp.data.data

          this.$refs.carForm?.node.reset()

          this.loading = false
        } catch  {
          console.error('Error fetching cars')
        }
      }
    },
    async mounted(){
      try {
        const resp = await http.get('/cars')
        this.cars = resp.data.data
        this.loading = false
      } catch  {
        console.error('Error fetching cars')
      }
    }
}
</script>