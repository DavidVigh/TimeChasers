<template>
  <BaseLayout>
    <div v-if="!loading" class="mx-3">
      <h1 class="text-2xl md:text-5xl text-gray-300 font-bold my-8 text-center">
        Manage {{ user.name }}'s Profile
      </h1>

      <div class="ml-8 my-10">
        <RouterLink to="/manage/users" class="px-4 py-2 bg-gray-700 font-bold text-white rounded-lg hover:bg-gray-800">
          ← Back to User Manage
        </RouterLink>
      </div>

      <!-- Left Side-->
      <div class="flex flex-col lg:flex-row justify-between gap-6 lg:gap-x-20 p-4">
        <div class="rounded-md bg-gray-800 p-5 w-full lg:w-6/12">
          <h3 class="text-center text-2xl lg:text-4xl font-bold mb-3 text-white">Edit User Data</h3>
          <FormKit type="form" @submit="submitChanges" :actions="false"
            class="flex flex-col gap-6 items-center text-center w-full" messages-class="hidden">
            <FormKit name="username" type="text" label="Username" validation="required|length:3,25"
              placeholder="Enter your username" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="editableUser.username" />
            <FormKit type="text" name="name" label="Name" validation="required" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" v-model="editableUser.name" />

            <FormKit type="email" name="email" label="Email" validation="required|email" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" v-model="editableUser.email" />

            <FormKit type="date" name="birth" label="Birthdate" validation="required|date" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" v-model="editableUser.birth" />

            <FormKit type="text" name="phone" label="Phone (Optional)" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" v-model="editableUser.phone" />


            <FormKit type="password" name="password" label="Password" validation="length:8"
              placeholder="Enter new password" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="editableUser.password" />
            <FormKit type="password" name="password_confirm" label="Confirm Password" validation="confirm:password"
              placeholder="Confirm new password" outer-class="w-full"
              input-class="w-full mb-3 text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="editableUser.password_confirm" />

            <FormKit type="file" label="Profile Picture" name="image" multiple="false"
              help="Upload a new profile picture (JPEG/PNG, max 2MB)" accept=".jpg,.png,.jpeg" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" @change="handleImageUpload" />

            <FormKit name="role" type='select' label="Role"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" @change="editableUser.role = role.content"
              v-model="editableUser.role" :options="[
                { label: 'User', value: 'user' },
                { label: 'Admin', value: 'admin' }]" />


            <FormKit type="text" name="description" label="Description" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" message-class="text-red-400" v-model="editableUser.description" />

            <div class="flex justify-center mt-8">
              <FormKit type="submit" label="Save Changes"
                input-class="w-full max-w-xs bg-blue-600 text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-blue-700 transition" />
            </div>
          </FormKit>
        </div>

        <!-- Right Side-->
        <div class="rounded-md bg-gray-800 p-5 w-full lg:w-6/12">
          <h3 class="text-center text-2xl lg:text-4xl font-bold mb-3 text-white">Live Preview</h3>
          <div class="flex flex-col items-center p-3">
            <img v-if="editableUser.imagePreview" :src="editableUser.imagePreview" alt="Profile Picture"
              class="w-24 h-24 rounded-full object-cover" />
            <img v-else-if="user.image" :src="`data:${user.image.type};base64,${user.image.image}`"
              alt="Profile Picture" class="w-24 h-24 rounded-full object-cover" />
            <img v-else :src="`https://ui-avatars.com/api/?name=${encodeURIComponent(editableUser.name)}`"
              alt="Profile Picture" class="w-24 h-24 rounded-full object-cover" />
          </div>
          <div class="mx-auto p-3 text-lg">
            <ul class="text-white">
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Username:</span>
                <span>{{ editableUser.username }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Name:</span>
                <span>{{ editableUser.name }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Email:</span>
                <span>{{ editableUser.email }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Birthdate:</span>
                <span>{{ editableUser.birth }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Phone:</span>
                <span v-if="editableUser.phone">{{ editableUser.phone }}</span>
                <span v-else>Not provided</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Role:</span>
                <span>{{ editableUser.role }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Description:</span>
                <span>{{ editableUser.description }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </BaseLayout>
</template>

<script>
import BaseLayout from '@layouts/BaseLayout.vue';
import { http } from '@utils/http.mjs';
import { useToast } from 'vue-toastification';

export default {
  data() {
    return {
      user: null,
      wantPassword: false,
      editableUser: {
        username: '',
        name: '',
        email: '',
        birth: '',
        phone: '',
        password: '',
        password_confirm: '',
        role: '',
        description: '',
        image: null,
        imagePreview: null,
      },
      loading: true,
    };
  },
  components: {
    BaseLayout,
  },
  async mounted() {
    try {
      const resp = await http.get(`/users/${this.$route.params.id}`);
      this.user = resp.data.data;
      this.editableUser = { ...this.user, password: '', password_confirm: '', imagePreview: null };
      this.loading = false;
    } catch (error) {
      console.error('Error loading user data:', error);
    }
  },
  methods: {
    async submitChanges(data) {
      try {
        if (!data.password) {
          delete data.password;
          delete data.password_confirm;
        }
        console.log(data)
        data.password_confirmation = data.password_confirm
        delete data.password_confirm
        delete data.wantPassword
        const resp = await http.post(`/users/${this.$route.params.id}?_method=PUT`, data, {
          headers: {
            Authorization: `Bearer ${localStorage.getItem('token')}`
          }
        });
        this.user = resp.data.data;
        useToast().success('User data updated successfully!');
        this.$router.push('/manage/users');
      } catch (error) {
        console.error('Error updating user data:', error);
        useToast().error('Failed to update user data.');
      }
    },
    handleImageUpload(event) {
      const file = event.target.files[0];
      if (file) {
        this.editableUser.image = file;
        this.editableUser.imagePreview = URL.createObjectURL(file);
      }
    },
  },
};
</script>