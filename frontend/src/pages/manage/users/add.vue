<template>
  <BaseLayout>
    <div class="mx-3">
      <h1 class="text-2xl md:text-5xl text-gray-300 font-bold my-8 text-center">
        Add a New User
      </h1>

      <div class="ml-8 my-10">
        <RouterLink to="/manage/users" class="px-4 py-2 bg-gray-700 font-bold text-white rounded-lg hover:bg-gray-800">
          ← Back to User Manage
        </RouterLink>
      </div>

      <div class="flex flex-col lg:flex-row justify-between gap-6 lg:gap-x-20 p-4">
        <!-- Left Side-->
        <div class="rounded-md bg-gray-800 p-5 w-full lg:w-6/12">
          <h3 class="text-center text-2xl lg:text-4xl font-bold mb-3 text-white">Add User Data</h3>
          <FormKit type="form" @submit="submitUser" :actions="false"
            class="flex flex-col gap-6 items-center text-center w-full"
            messages-class="hidden">
            <FormKit name="username" type="text" label="Username" validation="required|length:3,25"
              placeholder="Enter your username" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="newUser.username" />

            <FormKit name="firstname" type="text" label="Firstname" validation="required"
              placeholder="Enter your first name" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="newUser.firstname" />

            <FormKit name="lastname" type="text" label="Lastname" validation="required"
              placeholder="Enter your last name" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="newUser.lastname" />

            <FormKit name="email" type="email" label="E-mail" validation="required|email"
              placeholder="Enter your email address" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="newUser.email" />

            <FormKit name="phone" type="text" label="Phone (Optional)" placeholder="Enter your phone number"
              outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="newUser.phone" />

            <FormKit name="birth" type="date" label="Birthdate" validation="required|date"
              placeholder="Select your birth date" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="newUser.birth" />

            <FormKit name="password" type="password" label="Password" validation="required|length:8"
              placeholder="Enter your password" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="newUser.password" />

            <FormKit name="password_confirm" type="password" label="Confirm Password"
              validation="required|confirm:password|length:8" placeholder="Confirm your password" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" v-model="newUser.password_confirm" />

              <!-- <FormKit type="file" label="Profile Picture" name="image"
              help="Upload a new profile picture (JPEG/PNG, max 2MB)" accept=".jpg,.png,.jpeg" outer-class="w-full"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" @change="handleImageUpload" /> -->

          <FormKit name="role" type='select' label="Role"
              input-class="w-full text-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
              messages-class="text-red-400 text-sm mt-1" @change="newUser.role = role.label" v-model="newUser.role" 
              :options="[
                {label:'User',value:'user'},
                {label:'Admin',value:'admin'}]"
                 />

            <div class="flex justify-center mt-8">
              <FormKit type="submit" label="Add User"
                input-class="w-full max-w-xs bg-blue-600 text-white font-semibold py-2 px-8 rounded-lg shadow-md hover:bg-blue-700 transition" />
            </div>
          </FormKit>
        </div>

        <!-- Right Side-->
        <div class="rounded-md bg-gray-800 p-5 w-full lg:w-6/12">
          <h3 class="text-center text-2xl lg:text-4xl font-bold mb-3 text-white">Live Preview</h3>
          <div class="flex flex-col items-center p-3">
            <img v-if="newUser.imagePreview" :src="newUser.imagePreview" alt="Profile Picture"
              class="w-24 h-24 rounded-full object-cover" />
            <img v-else :src="`https://ui-avatars.com/api/?name=${encodeURIComponent(newUser.name)}`"
              alt="Profile Picture" class="w-24 h-24 rounded-full object-cover" />
          </div>
          <div class="mx-auto p-3 text-lg">
            <ul class="text-white">
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Username:</span>
                <span>{{ newUser.username }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Firstname:</span>
                <span>{{ newUser.firstname }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Lastname:</span>
                <span>{{ newUser.lastname }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Email:</span>
                <span>{{ newUser.email }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Phone:</span>
                <span>{{ newUser.phone }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Birthdate:</span>
                <span>{{ newUser.birth }}</span>
              </li>
              <li class="flex flex-col sm:flex-row justify-between py-2">
                <span class="font-semibold">Role:</span>
                <span>{{ newUser.role }}</span>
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
      newUser: {
        username: '',
        firstname: '',
        lastname: '',
        email: '',
        phone: '',
        birth: '',
        password: '',
        password_confirm: '',
        role: '',
        image: null,
        imagePreview: null,
      },
    };
  },
  components: {
    BaseLayout,
  },
  methods: {
    async submitUser(data, node) {
      console.log(data)
      try {
        data.password_confirmation = data.password_confirm
        delete data.password_confirm
        await http.post('/addUser', data,{
          headers: {
            Authorization: `Bearer ${localStorage.getItem('token')}`

          }})
        useToast().success("Successful registration!");
        setTimeout(() => {
          this.$router.push({ name: '/addUser' });
        }, 200);

      } catch (err) {
        useToast().error("Failed to add user.");
        console.log(err)
        node.setErrors(
          err.response.data.errors
        )
      }
    },  
    handleImageUpload(event) {
      const file = event.target.files[0];
      if (file) {
        this.newUser.image = file;
        this.newUser.imagePreview = URL.createObjectURL(file);
      }
    },
  },
};
</script>
