<template>
  <BaseLayout>
      <h1 class="text-2xl md:text-4xl mt-5 text-center font-bold"> Manage Circuits</h1>
      
      <div class="ml-8 my-10">
        <RouterLink to="/manage"
          class="px-4 py-2 bg-gray-700 font-bold text-white rounded-lg hover:bg-gray-800">
          ← Back to Manage Menu
        </RouterLink>
      </div>

      <div class="flex justify-end mt-12">
        <button type="button" @click="OpenAddModal"
          class="focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-lg px-7 py-3 me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
          Add a Circuit
        </button>
      </div>

      <FormKit
            type="form"
            @submit="filterCircuits"
            :actions="false"
            ref="circuitForm"
            messages-class="hidden"
        >
            <div class="flex flex-wrap items-end gap-4 px-4 mt-6">
                <FormKit
                    type="text"
                    name="id"
                    label="Circuit ID"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                />

                <FormKit
                    type="text"
                    name="name"
                    label="Circuit Name"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                />

                <FormKit
                    type="text"
                    name="country"
                    label="Country"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                />

                <FormKit
                    type="number"
                    name="min_length"
                    label="Min Length (m)"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                    min="0"
                />

                <FormKit
                    type="number"
                    name="max_length"
                    label="Max Length (m)"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                    min="0"
                />
                
                <FormKit
                    type="number"
                    name="min_opening_date"
                    label="Min Opening Date (year)"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                    min="0"
                />

                <FormKit
                    type="number"
                    name="max_opening_date"
                    label="Max Opening Date (year)"
                    input-class="w-full rounded px-3 py-2 text-black"
                    label-class="block mb-1 font-medium text-sm"
                    min="0"
                />


                <div class="flex-shrink-0 flex gap-3 justify-center pb-0.5">
                    <FormKit 
                        type="submit" 
                        label="Apply Filters"
                        input-class=" bg-blue-500 text-white px-10 py-2 rounded hover:bg-blue-600 cursor-pointer transition-all text-sm whitespace-nowrap"
                    />
                    <FormKit
                        type="button"
                        label="Reset"
                        @click="resetFilter"
                        input-class="bg-gray-500 text-white px-7 py-2 rounded hover:bg-gray-600 transition-all text-sm whitespace-nowrap"
                    />
                </div>
            </div>
        </FormKit>

      <div v-if="!loading">
        <table v-if="circuits.length != 0" class="w-full my-6 rounded-lg table-auto">
          <thead>
            <tr class="text-center text-sm md:text-lg bg-slate-700">
              <th class="px-2 md:px-4 py-2 border">Id</th>
              <th 
                class="px-2 md:px-4 py-2 border cursor-pointer hover:bg-slate-600"
                @click="setSort('name')"
              >
                Name
                <span v-if="sortBy === 'name'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
              </th>
              <th 
                class="px-2 md:px-4 py-2 border cursor-pointer hover:bg-slate-600"
                @click="setSort('length')"
              >
                Length
                <span v-if="sortBy === 'length'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
              </th>
              <th 
                class="px-2 md:px-4 py-2 border cursor-pointer hover:bg-slate-600"
                @click="setSort('country')"
              >
                Country
                <span v-if="sortBy === 'country'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
              </th>
              <th 
                class="px-2 md:px-4 py-2 border hidden md:table-cell cursor-pointer hover:bg-slate-600"
                @click="setSort('opening_date')"
              >
                Opening date
                <span v-if="sortBy === 'opening_date'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
              </th>
              <th class="px-2 md:px-4 py-2 border ">Action</th>
            </tr>
          </thead>
          <tbody class="text-black">
            <tr v-for="circuit in circuits" :key="circuit.id" class="text-center odd:bg-gray-300 even:bg-gray-100">
              <td class="px-2 md:px-4 py-2 border border-gray-300 text-sm">{{ circuit.id }}</td>
              <td class="px-2 md:px-4 py-2 border border-gray-300 text-sm font-medium">
                <p> {{ circuit.name }} </p>
              </td>
              <td class="text-center md:px-4 py-2 border border-gray-300 text-xs md:text-md">{{ circuit.length
                }} m</td>
              <td class="px-2 md:px-4 py-2 border border-gray-300 text-sm">{{ circuit.country }}</td>
              <td class="px-2 md:px-4 py-2 border border-gray-300 hidden md:table-cell text-sm">{{
                circuit.opening_date }}</td>
              <td class="px-2 md:px-4 py-2 border border-gray-300">
                <div class="flex flex-col lg:flex-row gap-2 items-center justify-center">
                  <Button @click="openEditModal(circuit)"
                  class="text-white bg-green-600 hover:bg-green-700 px-3 md:px-6 py-2 md:py-2.5 rounded-lg text-xs md:text-sm transition-all">
                    Manage
                  </Button>
                  <button
                    @click="showDelConfModal = true; delCircuit = circuit"
                    class="text-white bg-red-400 hover:bg-red-500 px-3 md:px-5 py-2 md:py-2.5 rounded-lg text-xs md:text-sm transition-all">
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div v-else class="text-center mt-5">
          <p class="text-2xl">No circuits found.</p>
        </div>
      </div>

      <Loading v-else />

      <div v-if="IsAddingCircuit"
        class="fixed inset-0 z-50 flex justify-center items-center bg-opacity-50 bg-black/75 backdrop-blur-sm">
        <div class="relative p-6 w-full max-w-md bg-gray-800 rounded-2xl shadow-xl max-h-[90vh] flex flex-col">
          <div class="flex items-center justify-between p-4 border-b border-gray-300 shrink-0">
            <h3 class="text-2xl font-semibold text-white w-full">
              Add New Circuit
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
            <FormKit type="form" @submit="submitCircuit" :actions="false"
              class="flex flex-col gap-6 items-center text-center w-full"
              messages-class="hidden">

              <FormKit type="text" name="name" label="Name" validation="required" outer-class="w-full"
                input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" />

              <FormKit type="number" name="length" label="Length (m)" validation="required|number|min:0"
                outer-class="w-full"
                input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" />

              <FormKit type="text" name="country" label="Country" validation="required" outer-class="w-full"
                input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" />

              <FormKit type="number" name="opening_date" label="Opening Date"
                :validation="`required|between:0,${new Date().getFullYear()}`" outer-class="w-full"
                input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" />

              <div class="flex justify-center mt-8">
                <FormKit type="submit" label="Add New Circuit"
                  input-class="w-full max-w-xs bg-blue-600 text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-blue-700 transition" />
              </div>
            </FormKit>
          </div>
        </div>
      </div>
      <div v-if="IsEditingACircuit"
        class="fixed inset-0 z-50 flex justify-center items-center bg-opacity-50 bg-black/75 backdrop-blur-sm">
        <div class="relative p-6 w-full max-w-md bg-gray-800 rounded-2xl shadow-xl max-h-[90vh] flex flex-col">
          <div class="flex items-center justify-between p-4 border-b border-gray-300 shrink-0">
            <h3 class="text-2xl font-semibold text-white w-full">
              Edit a circuit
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
            <FormKit type="form" @submit="UpdateCircuit" :actions="false"
              class="flex flex-col gap-6 items-center text-center w-full"
              messages-class="hidden">

              <FormKit type="text" name="name" label="Name" validation="required" outer-class="w-full"
                :value="selectedCircuit?.name"
                input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" />

              <FormKit type="number" name="length" label="Length (m)" validation="required|number|min:0"
                outer-class="w-full" :value="selectedCircuit?.length"
                input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" />

              <FormKit type="text" name="country" label="Country" validation="required" outer-class="w-full"
                :value="selectedCircuit?.country"
                input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" />

              <FormKit type="number" name="opening_date" label="Opening Date" :value="selectedCircuit?.opening_date"
                :validation="`required|between:0,${new Date().getFullYear()}`" outer-class="w-full"
                input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" />

              <div class="flex justify-center mt-8">
                <FormKit type="submit" label="Save changes"
                  input-class="w-full max-w-xs bg-blue-600 text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-blue-700 transition" />
              </div>
            </FormKit>
          </div>
        </div>
      </div>

    <ConfirmModal
      v-model:show="showDelConfModal"
      title="Delete Circuit Confirmation"
      confirm-text="Delete"
      cancel-text="Cancel"
      @confirm="deleteCircuit(delCircuit.id)"
      @cancel="delCircuit = null"
      :message="`Are you sure you want to delete the ${delCircuit?.name}?`"
    />

  </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { mapState } from 'pinia'
import { http } from '@utils/http.mjs'
import { useToast } from 'vue-toastification'
import Loading from '@components/Loading.vue'
import ConfirmModal from '@components/ConfirmModal.vue'



export default {
  data() {
    return {
      circuits: [],
      loading: true,
      IsAddingCircuit: false,
      IsEditingACircuit: false,
      selectedCircuit: null,
      sortBy: '',
      sortOrder: 'asc',
      showDelConfModal: false,
      delCircuit: null
    }
  },
  components: {
    BaseLayout,
    Loading,
    ConfirmModal
  },
  methods: {
    closeModal() {
      this.IsAddingCircuit = false;
      this.IsEditingACircuit = false;
      this.selectedCircuit = null;
    },
    OpenAddModal() {
      this.IsAddingCircuit = true;
    },
    openEditModal(circuit) {
      this.selectedCircuit = { ...circuit };
      this.IsEditingACircuit = true;
    },
    async deleteCircuit(id) {
      try {
        await http.delete(`/circuits/${id}`);

        this.circuits = this.circuits.filter(c => c.id !== id);

        useToast().success("Circuit has been successfully deleted!");
        this.closeModal();
      } catch (error) {
        console.error("Error! Could not delete the circuit.", error);
        if (error.response) {
          console.error("Server Response:", error.response.data);
        }
        useToast().error("Failed to delete circuit. Please try again.");
      }
    },

    async submitCircuit(circuit) {
      try {
        const resp = await http.post('/circuits', circuit);
        this.circuits.push(resp.data.data);
        useToast().success("Circuit successfully added!");
        this.closeModal();
      } catch (error) {
        console.error("Error! Could not post the circuit.", error);
        if (error.response) {
          console.error("Server Response:", error.response.data);
        }
      }
    },
    async UpdateCircuit(updatedCircuit) {
      try {
        const resp = await http.post(`/circuits/${this.selectedCircuit.id}?_method=PUT`, updatedCircuit);

        const index = this.circuits.findIndex(c => c.id === this.selectedCircuit.id);
        console.log(resp.data.data)
        this.circuits[index] = resp.data.data;

        useToast().success("Circuit successfully updated!");
        this.closeModal();
      } catch (error) {
        console.error("Error! Could not update the circuit.", error);
        if (error.response) {
          console.error("Server Response:", error.response.data);
        }
        useToast().error("Failed to update circuit. Please try again.");
      }
    },
    async filterCircuits(data) {
            this.loading = true
            data.sort_by = this.sortBy,
            data.sort_order = this.sortOrder
            try {
                const resp = await http.get(`/circuits`, { params: data })
                this.circuits = resp.data.data
                this.loading = false
            } catch {
                console.log("Error! Could not reach the API.")
            }
        },
        async resetFilter(){
            this.loading = true
            try {
                this.sortBy = ''
                this.sortOrder = 'asc'
                const resp = await http.get('/circuits')
                this.circuits = resp.data.data

                this.$refs.circuitForm?.node.reset()

                this.loading = false
            } catch  {
                console.log("Error! Could not reach the API.")
            }
        },
        setSort(field) {
            if (this.sortBy === field) {
                this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc'
            } else {
                this.sortBy = field
                this.sortOrder = 'asc'
            }
            this.$refs.circuitForm.node.submit()
        }

  },
  computed: {
    ...mapState(useAuthStore, ['user'])
  },
  async mounted() {
    try {
      const resp = await http.get(`/circuits`)
      this.circuits = resp.data.data
      this.loading = false
    } catch {
      console.log("Error! Could not reach the API.")
    }
  }
}
</script>