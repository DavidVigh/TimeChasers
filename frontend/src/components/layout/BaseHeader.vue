<template>
  <nav class="flex items-center justify-between bg-[#87a8c3] p-5 mx-auto max-w-7xl shadow-lg rounded-b-lg text-white font-bold text-xl relative border-x border-b border-black">

    <div class="hidden sm:flex items-center gap-8 ml-7">
      <RouterLink to="/circuits" class="hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">Circuits</RouterLink>
    </div>

    <RouterLink to="/" class="text-4xl text-center sm:text-left sm:ml-10">Time Chasers</RouterLink>

    <div class="flex items-center">
      <div class="hidden sm:flex gap-8 mr-7">
        <RouterLink v-if="!user" to="/auth/login" class="hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">Sign In</RouterLink>
        <RouterLink v-if="!user" to="/auth/register" class="hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">Sign Up</RouterLink>
        <RouterLink v-if="user && user.role == 'admin'" to="/manage" class="hover:text-[#3b82f6] hover:scale-105 transition-all duration-300" >Manage</RouterLink>
        <RouterLink v-if="user" :to="{ name: '/users/[id]/', params: { id: user.id } }" class="hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" class="fill-current">
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
          </svg>
        </RouterLink>
        <button v-if="user" @click="logout" class="hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="logout" width="30" height="30" class="fill-current">
            <path d="M4,12a1,1,0,0,0,1,1h7.59l-2.3,2.29a1,1,0,0,0,0,1.42,1,1,0,0,0,1.42,0l4-4a1,1,0,0,0,.21-.33,1,1,0,0,0,0-.76,1,1,0,0,0-.21-.33l-4-4a1,1,0,1,0-1.42,1.42L12.59,11H5A1,1,0,0,0,4,12ZM17,2H7A3,3,0,0,0,4,5V8A1,1,0,0,0,6,8V5A1,1,0,0,1,7,4H17a1,1,0,0,1,1,1V19a1,1,0,0,1-1,1H7a1,1,0,0,1-1-1V16a1,1,0,0,0-2,0v3a3,3,0,0,0,3,3H17a3,3,0,0,0,3-3V5A3,3,0,0,0,17,2Z"></path>
          </svg>
        </button>
      </div>

      
      <div class="sm:hidden">
        <button @click="toggleMenu" class="text-white">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="33" height="33" class="fill-current">
            <path d="M4,6H20V8H4ZM4,12H20V14H4ZM4,18H20V20H4Z"/>
          </svg>
        </button>
      </div>
    </div>

    <div v-if="isMenuOpen" class="absolute right-0 top-[90%] bg-[#87a8c3] w-full rounded-b-lg shadow-lg sm:hidden">
      <RouterLink to="/circuits" class="block px-5 py-2 hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">Circuits</RouterLink>
      <RouterLink v-if="!user" to="/auth/login" class="block px-5 py-2 hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">Sign In</RouterLink>
      <RouterLink v-if="!user" to="/auth/register" class="block px-5 py-2 hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">Sign Up</RouterLink>
      <RouterLink v-if="user && user.role == 'admin'" to="/manage" class="block px-5 py-2 hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">Manage</RouterLink>
      <RouterLink v-if="user" :to="{ name: '/users/[id]/', params: { id: user.id } }" class="block px-5 py-2 hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">
        Profile
      </RouterLink>
      <button v-if="user" @click="logout" class="block px-5 py-2 hover:text-[#3b82f6] hover:scale-105 transition-all duration-300">
        Logout
      </button>
    </div>
  </nav>
</template>
<script>
import { useAuthStore } from '@stores/AuthStore.mjs'
import { mapState, mapActions } from 'pinia'
export default {
  data() {
    return {
      isMenuOpen: false
    };
  },
  computed:{
    ...mapState(useAuthStore, ['user'])
  },
  methods:{
    ...mapActions(useAuthStore, ['logout']),
    toggleMenu() {
      this.isMenuOpen = !this.isMenuOpen
    },
  }
}
</script>