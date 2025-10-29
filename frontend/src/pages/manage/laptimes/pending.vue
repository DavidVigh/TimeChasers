<template>
  <BaseLayout>
    <h1 class="text-2xl md:text-4xl mt-5 text-center font-bold">Pending racelaps</h1>


    <div>
      <div class="flex justify-center my-6">
        <RouterLink :to="{ name: '/manage/laptimes/', params: { id: $route.params.id } }"
          class="bg-gray-600 text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-gray-700 transition">
          Manage Racelaps
        </RouterLink>
      </div>
      <Loading v-if="loading" />
      <div v-for="circuit in circuits" :key="circuit.id" class="mb-10">
        <div v-if="circuit.racelaps.length != 0">

          <h2 class="text-2xl font-semibold mb-4">{{ circuit.name }}</h2>
          <!--RouterLink to manage circuit?-->
          <table class="table-auto w-full border-collapse border border-gray-300">
            <thead>
              <tr class="text-center text-sm md:text-lg bg-slate-700">
                <th class="border px-4 py-2">Racelap ID</th>
                <th class="border px-4 py-2">Time</th>
                <th class="border px-4 py-2">Date</th>
                <th class="border py-2">User</th>
                <th class="border px-4 py-2">Actions</th>
              </tr>
            </thead>
            <tbody class="text-black">
              <tr v-for="racelap in circuit.racelaps" :key="racelap.id"
                class="text-center odd:bg-gray-300 even:bg-gray-100">
                <td class="border border-gray-300 px-4 py-2 text-center font-semibold">{{ racelap.id }}</td>
                <td class="border border-gray-300 px-4 py-2 text-center">{{ racelap.time }}</td>
                <td class="border border-gray-300 px-4 py-2 text-center">{{ racelap.date }}</td>
                <td class="border border-gray-300 px-4 py-2 text-center">{{ racelap.user?.name || 'N/A' }}
                  <!--RouterLink?-->
                </td>
                <td class="border border-gray-300 px-4 py-2 text-center">
                  <RouterLink :to="{ name: `/manage/laptimes/[id]/show`, params: { id: racelap.id } }"
                    class="bg-blue-500 text-white  px-4 py-2 rounded hover:bg-blue-600 transition">Show
                  </RouterLink>
                </td>
              </tr>
            </tbody>
          </table>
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
      circuits: [],
      loading: true
    }
  },
  components: {
    BaseLayout,
    Loading
  },
  methods: {
    async fetchCircuits() {
      try {
        const resp = await http.get('/racelaps?status=pending')

        this.circuits = resp.data.data.map(circuit => ({
          id: circuit.id,
          name: circuit.name,
          racelaps: circuit.racelaps.filter(racelap => racelap.status === 'pending')
        }))

        this.loading = false
      } catch (error) {
        console.error('Error fetching circuits and racelaps:', error)
        useToast().error('Failed to load circuits and racelaps.')
      }
    }
  },
  async mounted() {
    this.fetchCircuits()
  }
}
</script>