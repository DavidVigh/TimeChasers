<template>
    <BaseLayout>
        <div v-if="!loading">
            <h1 class="text-3xl md:text-6xl mt-5 text-center font-bold">{{ circuit.name }}</h1>

            <!-- Circuit Information Section -->
            <div
                class="w-full md:w-6/8 mx-auto text-base md:text-xl mt-8 flex flex-col md:flex-row justify-center divide-y md:divide-y-0 md:divide-x-2">
                <p class="font-semibold p-4">
                    Length: <span class="font-normal ps-6">{{ circuit.length }} meters</span>
                </p>

                <p class="font-semibold p-4">
                    Country: <span class="font-normal ps-6">{{ circuit.country }}</span>
                </p>

                <p class="font-semibold p-4">
                    Opening date: <span class="font-normal ps-6">{{ circuit.opening_date }}</span>
                </p>
            </div>

            <div class="ml-8 my-10">
                <RouterLink :to="{ name: '/circuits/' }"
                    class="px-4 py-2 bg-gray-700 font-bold text-white rounded-lg hover:bg-gray-800">
                    ← Back to the Circuits
                </RouterLink>
            </div>

            <!-- Race Laps Section -->
            <h2 class="text-3xl md:text-5xl ml-4 md:ml-28 mt-8 font-bold">Race laps</h2>

            <FormKit
                type="form"
                @submit="filterRacelaps"
                :actions="false"
                ref="racelapForm"
                form-class="w-full md:w-4/5 mx-auto"
                messages-class="hidden"
            >
                <div class="flex flex-wrap items-end gap-4 px-4 mt-6">
                    <FormKit
                        type="text"
                        name="driver"
                        label="Driver Name"
                        v-model="filters.driver"
                        input-class="w-full rounded px-3 py-2 text-black"
                        label-class="block mb-1 font-medium text-sm"
                    />

                    <FormKit
                        type="time"
                        min="00:00:01" 
                        step="1"
                        name="min_time"
                        label="Min Laptime"
                        v-model="filters.min_time"
                        input-class="w-full rounded px-3 py-2 text-black"
                        label-class="block mb-1 font-medium text-sm"
                    />

                    <FormKit
                        type="time"
                        min="00:00:01" 
                        step="1"
                        name="max_time"
                        label="Max Laptime"
                        v-model="filters.max_time"
                        input-class="w-full rounded px-3 py-2 text-black"
                        label-class="block mb-1 font-medium text-sm"
                    />
                    
                    <FormKit
                        type="date"
                        name="min_date"
                        label="Min Date"
                        v-model="filters.min_date"
                        input-class="w-full rounded px-3 py-2 text-black"
                        label-class="block mb-1 font-medium text-sm"
                    />

                    <FormKit
                        type="date"
                        name="max_date"
                        label="Max Date"
                        v-model="filters.max_date"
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
                            label="Reset"
                            @click="resetFilter"
                            input-class="bg-gray-500 text-white px-7 py-2 rounded hover:bg-gray-600 transition-all text-sm whitespace-nowrap"
                        />
                    </div>
                </div>
            </FormKit>

            <table
                v-if="circuit.racelaps.length !== 0"
                class="my-6 mx-auto w-full md:w-4/5 border border-slate-500 border-collapse rounded-lg">
                <thead>
                    <tr class="text-left text-base md:text-xl bg-slate-700">
                        <th
                            class="px-2 md:px-4 py-2 text-left border-b-2 border-slate-500 cursor-pointer hover:bg-slate-600"
                            @click="setSort('driver')"
                        >
                            Driver
                            <span v-if="sortBy === 'driver'">
                            {{ sortOrder === 'asc' ? '↑' : '↓' }}
                            </span>
                        </th>
                        <th
                            class="px-2 md:px-4 py-2 text-center border-b-2 border-slate-500 cursor-pointer hover:bg-slate-600"
                            @click="setSort('time')"
                        >
                            Laptime
                            <span v-if="sortBy === 'time'">
                            {{ sortOrder === 'asc' ? '↑' : '↓' }}
                            </span>
                        </th>
                        <th
                            class="px-2 md:px-4 py-2 text-left border-b-2 border-slate-500 cursor-pointer hover:bg-slate-600"
                            @click="setSort('date')"
                        >
                            Date
                            <span v-if="sortBy === 'date'">
                            {{ sortOrder === 'asc' ? '↑' : '↓' }}
                            </span>
                        </th>
                    </tr>
                </thead>
                <tbody class="text-black">
                    <tr
                    v-for="racelap in circuit.racelaps"
                    :key="racelap.id"
                    class="odd:bg-gray-100 even:bg-white border-b border-slate-300 text-base"
                    >
                        <td class="px-2 md:px-4 py-2 text-left font-bold">
                            <RouterLink
                            :to="{ name: '/users/[id]/', params: { id: racelap.user.id } }"
                            class="hover:text-red-600"
                            >
                            {{ racelap.user.name }}
                            </RouterLink>
                        </td>
                        <td class="px-2 md:px-4 py-2 text-center font-bold">
                            <RouterLink
                            :to="{ name: '/circuits/[id]/racelaps/[rid]', params: { id: circuit.id, rid: racelap.id } }"
                            class="hover:text-red-600"
                            >
                            {{ racelap.time }}
                            </RouterLink>
                        </td>
                        <td class="px-2 md:px-4 py-2 text-left">
                            {{ racelap.date }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-else class="text-center mt-5">
                <p class="text-2xl"> No racelap found.
                </p>
            </div>
        </div>
        <Loading v-else />

    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { http } from '@utils/http.mjs'
import Loading from '@components/Loading.vue'

export default {
    data() {
        return {
            circuit: null,
            loading: true,
            sortBy: '',
            sortOrder: 'asc',
            filters: {
                driver: '',
                min_time: '',
                max_time: '',
                min_date: '',
                max_date: '',
            },
        }
    },
    components: {
        BaseLayout,
        Loading
    },
    methods:{
        async filterRacelaps(data) {
            this.loading = true
            data.sort_by = this.sortBy
            data.sort_order = this.sortOrder
            try {
                const resp = await http.get(`/circuits/${this.$route.params.id}`, { params: data })
                this.circuit = resp.data.data
                this.loading = false
            } catch (err){
                console.log(err)
                console.log("Error! Could not reach the API.")
            }
        },
        async resetFilter(){
            this.loading = true
            try {
                this.sortBy = ''
                this.sortOrder = 'asc'
                const resp = await http.get(`/circuits/${this.$route.params.id}`)
                this.circuit = resp.data.data

                this.filters.driver = ''
                this.filters.min_time = ''
                this.filters.max_time = ''
                this.filters.min_date = ''
                this.filters.max_date = ''
                this.$refs.racelapForm?.node.reset()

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
            this.$refs.racelapForm?.node.submit()
        }
    },
    async mounted() {
        try {
            const resp = await http.get(`/circuits/${this.$route.params.id}`)
            this.circuit = resp.data.data
            this.loading = false
        } catch {
            console.log("Error! Could not reach the API.")
        }
    }
}
</script>