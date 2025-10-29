<template>
  <BaseLayout>
    <h1 class="text-2xl md:text-4xl mt-5 text-center font-bold"> Manage Users</h1>
    <div class="flex justify-between items-center mt-12">
      <RouterLink to="/manage" class="px-4 py-2 bg-gray-700 font-bold text-white rounded-lg hover:bg-gray-800">
        ← Back to Manage
      </RouterLink>

      <RouterLink to="users/add" type="button"
        class="focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-lg px-7 py-3 me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
        Add a User
      </RouterLink>
    </div>

    <FormKit
      type="form"
      @submit="filterUsers"
      :actions="false"
      ref="userForm"
      messages-class="hidden"
    >
      <div class="flex flex-wrap items-end gap-4 px-4 mt-6">
        <FormKit
          type="text"
          name="id"
          label="User ID"
          input-class="w-full rounded px-3 py-2 text-black"
          label-class="block mb-1 font-medium text-sm"
        />

        <FormKit
          type="text"
          name="name"
          label="Name"
          input-class="w-full rounded px-3 py-2 text-black"
          label-class="block mb-1 font-medium text-sm"
        />

        <FormKit
          type="text"
          name="email"
          label="Email"
          input-class="w-full rounded px-3 py-2 text-black"
          label-class="block mb-1 font-medium text-sm"
        />

        <FormKit
          type="select"
          name="role"
          label="Role"
          :options="[
            { value: 'admin', label: 'Admin' },
            { value: 'user', label: 'User' }
          ]"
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

    <div v-if="!loading">
      <table v-if="users.length != 0" class="w-full mb-10 mt-4 rounded-lg table-auto">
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
              @click="setSort('email')"
            >
              Email
              <span v-if="sortBy === 'email'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
            </th>
            <th 
              class="px-2 md:px-4 py-2 border cursor-pointer hover:bg-slate-600"
              @click="setSort('role')"
            >
              Role
              <span v-if="sortBy === 'role'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
            </th>
            <th 
              class="px-2 md:px-4 py-2 border cursor-pointer hover:bg-slate-600"
              @click="setSort('birth')"
            >
              Birthday
              <span v-if="sortBy === 'birth'">{{ sortOrder === 'asc' ? '↑' : '↓' }}</span>
            </th>
            <th class="px-2 md:px-4 py-2 border">Phone</th>
            <th class="px-2 md:px-4 py-2 border">Action</th>
          </tr>
        </thead>
        <tbody class="text-black">
          <tr v-for="user in users" :key="user.id" class="text-center odd:bg-gray-300 even:bg-gray-100">
            <td class="px-2 md:px-4 py-2 border border-gray-300 text-sm">{{ user.id }}</td>
            <td class="px-2 md:px-4 py-2 border border-gray-300 text-sm font-medium">
              <p> {{ user.name }} </p>
            </td>
            <td class="px-2 md:px-4 py-2 border border-gray-300 text-sm">{{ user.email }}</td>
            <td v-if="user.role == 'admin'" class="px-2 bg-red-300 md:px-4 py-2 border border-gray-300 text-sm">{{
              user.role }}</td>
            <td v-else class="px-2 md:px-4 py-2 border border-gray-300 text-sm">{{ user.role }}</td>
            <td class="px-2 md:px-4 py-2 border border-gray-300 text-sm">{{ user.birth }}</td>
            <td v-if="user.phone" class="px-2 md:px-4 py-2 border border-gray-300 text-sm">{{ user.phone }}</td>
            <td v-else class="px-2 md:px-4 py-2 border border-gray-300 text-sm">Not provided</td>
            <td>
              <div class="flex flex-col m-2 lg:flex-row gap-2 items-center justify-center">
                <RouterLink :to="{ name: '/manage/users/[id]', params: { id: user.id } }"
                class="text-white bg-green-600 hover:bg-green-700 px-3 md:px-6 py-2 md:py-2.5 rounded-lg text-xs md:text-sm transition-all">
                  Manage
                </RouterLink>
                <button @click="DeleteUser(user.id)"
                  class="text-white bg-red-400 hover:bg-red-500 px-3 md:px-5 py-2 md:py-2.5 rounded-lg text-xs md:text-sm transition-all">
                  Delete
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-else class="text-center mt-5">
        <p class="text-2xl">No users found.</p>
      </div>
    </div>
  </BaseLayout>
</template>

<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { mapState } from 'pinia'
import { http } from '@utils/http.mjs'
import { useToast } from 'vue-toastification'

export default {
  data() {
    return {
      users: [],
      loading: true,
      selectedUser: null,
      sortBy: '',
      sortOrder: 'asc',
    }
  },
  components: {
    BaseLayout,
  },
  methods: {

    async DeleteUser(selectedUser) {
      console.log(selectedUser)
      try {
        await http.delete(`/users/${selectedUser}`);
        this.users = this.users.filter(u => u.id !== selectedUser);
        useToast().success("User has been successfully deleted!");

      } catch (error) {
        console.error("Error! Could not delete the user.", error);
        if (error.response) {
          console.error("Server Response:", error.response.data);
        }
        useToast().error("Failed to delete user. Please try again.");
      }
    },
    async register(data, node) {
      console.log(data, node)
      try {
        data.password_confirmation = data.password_confirm
        delete data.password_confirm
        await http.post('/register', data)
        useToast().success("Successfuly added a user!");


      } catch (err) {
        node.setErrors(
          err.response.data.errors
        )
      }
    },
    async UpdateUser(updatedUser) {
      try {
        const resp = await http.post(`/users/${this.selectedUser.id}?_method=PUT`, updatedUser);
        const index = this.users.findIndex(u => u.id === this.selectedUser.id);
        this.users[index] = resp.data.data;
        useToast().success("User successfully updated!");
        this.closeModal();
      } catch (error) {
        console.error("Error! Could not update the user.", error);
        if (error.response) {
          console.error("Server Response:", error.response.data);
        }
        useToast().error("Failed to update user. Please try again.");
      }
    },
    async filterUsers(data) {
      this.loading = true;
      data.sort_by = this.sortBy;
      data.sort_order = this.sortOrder;
      try {
        const resp = await http.get('/users', { params: data });
        this.users = resp.data.data;
      } catch (error) {
        console.error("Error fetching users:", error);
      } finally {
        this.loading = false;
      }
    },
    async resetFilter() {
      this.loading = true;
      try {
        this.sortBy = '';
        this.sortOrder = 'asc';
        const resp = await http.get('/users');
        this.users = resp.data.data;

        this.$refs.userForm?.node.reset();
      } catch (error) {
        console.error("Error resetting filters:", error);
      } finally {
        this.loading = false;
      }
    },
    setSort(field) {
      if (this.sortBy === field) {
        this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc';
      } else {
        this.sortBy = field;
        this.sortOrder = 'asc';
      }
      this.$refs.userForm.node.submit();
    },
    async fetchUsers() {
      this.loading = true;
      try {
        const resp = await http.get('/users', {
          params: {
            sort_by: this.sortBy,
            sort_order: this.sortOrder,
          },
        });
        this.users = resp.data.data;
      } catch (error) {
        console.error('Error fetching users:', error);
      } finally {
        this.loading = false;
      }
    },
  },
  computed: {
    ...mapState(useAuthStore, ['user'])
  },
  async mounted() {
    await this.resetFilter();
  }
}
</script>