<template>
    <BaseLayout>
        <h1 class="text-2xl md:text-4xl mt-5 text-center font-bold">Circuits</h1>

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
            <table
                v-if="circuits.length != 0"
                class="w-full my-6 rounded-lg table-auto border border-slate-500 border-collapse"
                >
                <thead>
                    <tr class="text-left text-base md:text-lg bg-slate-700">
                        <th
                            class="px-2 md:px-4 py-2 text-left border-b-2 border-slate-500 cursor-pointer hover:bg-slate-600"
                            @click="setSort('name')"
                        >
                            Name
                            <span v-if="sortBy === 'name'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
                        </th>
                        <th
                            class="px-2 md:px-4 py-2 text-center border-b-2 border-slate-500 cursor-pointer hover:bg-slate-600"
                            @click="setSort('length')"
                        >
                            Length
                            <span v-if="sortBy === 'length'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
                        </th>
                        <th
                            class="px-2 md:px-4 py-2 text-left border-b-2 border-slate-500 cursor-pointer hover:bg-slate-600"
                            @click="setSort('country')"
                        >
                            Country
                            <span v-if="sortBy === 'country'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
                        </th>
                        <th
                            class="px-2 md:px-4 py-2 text-left hidden md:table-cell border-b-2 border-slate-500 cursor-pointer hover:bg-slate-600"
                            @click="setSort('opening_date')"
                        >
                            Opening date
                            <span v-if="sortBy === 'opening_date'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="text-black">
                    <tr
                    v-for="circuit in circuits"
                    :key="circuit.id"
                    class="odd:bg-gray-100 even:bg-white border-b border-slate-300 text-base"
                    >
                        <td class="px-2 md:px-4 py-2 font-medium text-left">
                            <RouterLink
                            :to="{ name: '/circuits/[id]/', params: { id: circuit.id } }"
                            class="hover:text-red-600"
                            >
                            {{ circuit.name }}
                            </RouterLink>
                        </td>
                        <td class="px-2 md:px-4 py-2 text-center">
                            {{ circuit.length }} m
                        </td>
                        <td class="px-2 md:px-4 py-2 text-left">
                            {{ circuit.country }}
                        </td>
                        <td class="px-2 md:px-4 py-2 hidden md:table-cell text-left">
                            {{ circuit.opening_date }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-else class="text-center mt-5">
                <p class="text-2xl">No circuits found.</p>
            </div>
        </div>
        <Loading v-else/>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { http } from '@utils/http.mjs'
import Loading from '@components/Loading.vue'

export default {
    data() {
        return {
            circuits: [],
            loading: true,
            sortBy: '',
            sortOrder: 'asc'
        }
    },
    components: {
        BaseLayout,
        Loading
    },
    methods:{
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