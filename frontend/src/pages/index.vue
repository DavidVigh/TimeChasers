<template>
  <BaseLayout>
    <h1 class="lg:text-6xl text-4xl font-bold my-4 text-center">Welcome to Timechasers!</h1>
    <h2 class="lg:text-4xl text-xl font-semibold my-4 text-center">Your Ultimate Car Performance Platform</h2>
    <p class="w-2/4 mx-auto md:text-lg text-sm italic my-2 text-center">
      Are you a car enthusiast, a racing driver, or simply curious about automotive performance? <span
        class="font-bold">Timechasers</span> is your
      go-to destination for all things speed and power.
    </p>

    <article class="text-left bg-gray-700 mx-4 mt-6 p-6 rounded-2xl border border-gray-600">
      <h3 class="md:text-3xl text-xl font-bold py-2">What We Offer:</h3>
      <ul class="md:text-xl text-md font-bold pb-2">
        <li class="my-2 flex flex-col md:grid md:grid-cols-2 justify-between">
          <span>Comprehensive Track Database:</span>
          <span class="font-normal pb-2 border-b">Explore a vast collection of racetracks worldwide, complete with
            detailed layouts and elevation profiles.</span>
        </li>
        <li class="my-2 flex flex-col md:grid md:grid-cols-2 justify-between">
          <span>User Benchmarking:</span>
          <span class="font-normal border-b pb-4">Compare your lap times with other users and see how your car stacks up
            against the
            competition.</span>
        </li>
        <li class="my-2 flex flex-col md:grid md:grid-cols-2 justify-between">
          <span>Performance Analysis:</span>
          <span class="font-normal pb-4 border-b">Dive deep into your driving data to identify areas for improvement and
            optimize
            your
            setup.</span>
        </li>
        <li class="my-2 flex flex-col md:grid md:grid-cols-2 justify-between">
          <span>Community Forum:</span>
          <span class="font-normal pb-4 border-b">Connect with fellow enthusiasts, share experiences, and discuss the
            latest
            automotive trends.</span>
        </li>
      </ul>

    </article>

    <article class="text-center bg-gray-800 mx-4 my-10 p-8 rounded-2xl shadow-xl border border-gray-700">
  <div class="max-w-5xl mx-auto">
    <h3 class="md:text-4xl text-2xl font-bold text-sky-400 mb-6 tracking-wide">
      🏎️ Premium Circuit Collection
    </h3>

    <div class="text-gray-300 mb-8 space-y-6">
      <p class="text-lg leading-relaxed">
        Discover <span class="text-sky-300">curated collections</span> featuring:
      </p>

      <ul class="grid grid-cols-1 md:grid-cols-3 gap-5 text-center">
        <li class="p-4 bg-gray-700 rounded-lg hover:bg-gray-600 transition-colors border border-gray-600 md:min-h-[180px] flex flex-col items-center justify-center">
          <div class="space-y-3">
            <span class="block text-sky-300 font-semibold md:text-xl text-lg">Historic Legends</span>
            <span class="text-base md:text-lg text-gray-300">Pre-1960 classics</span>
            <div class="text-sm md:text-base text-white mt-2">Includes circuits from 8 countries</div>
          </div>
        </li>

        <li class="p-4 bg-gray-700 rounded-lg hover:bg-gray-600 transition-colors border border-gray-600 md:min-h-[180px] flex flex-col items-center justify-center">
          <div class="space-y-3">
            <span class="block text-sky-300 font-semibold md:text-xl text-lg">Modern Classics</span>
            <span class="text-base md:text-lg text-gray-300">1960-1999 era</span>
            <div class="text-sm md:text-base text-white mt-2">12 international tracks</div>
          </div>
        </li>

        <li class="p-4 bg-gray-700 rounded-lg hover:bg-gray-600 transition-colors border border-gray-600 md:min-h-[180px] flex flex-col items-center justify-center">
          <div class="space-y-3">
            <span class="block text-sky-300 font-semibold md:text-xl text-lg">New Generation</span>
            <span class="text-base md:text-lg text-gray-300">Post-2000 circuits</span>
            <div class="text-sm md:text-base text-white mt-2">Cutting-edge facilities</div>
          </div>
        </li>
      </ul>

      <p class="pt-6 text-gray-200 text-xl font-medium">
        Professional analytics package includes:
        <span class="block mt-3 text-sky-300 text-base font-mono">
          Verified lap records • Weather pattern tracking • Real-time commentary
        </span>
      </p>
    </div>

    <RouterLink to="/circuits"
      class="inline-block bg-sky-800 hover:bg-sky-700 text-white font-semibold py-5 px-16 rounded-full text-xl transition-all duration-300 transform hover:scale-[1.02] border border-sky-900 shadow-lg mx-auto">
      Explore Circuits
    </RouterLink>
  </div>
</article>



    <article v-if="!user" class="text-center text-4xl bg-cyan-950 mx-4 mb-10 p-6 rounded-2xl border border-cyan-800">

      <h3 class="md:text-3xl text-xl font-bold py-2">Join the Timechasers Community Today!</h3>

      <div class="flex flex-col md:flex-row items-center md:justify-between py-4">
        <p class="my-2 md:px-16 md:text-xl text-sm md:w-9/12 w-full">Whether you're a seasoned pro or a casual driver,
          Timechasers has
          something
          for everyone. Sign up now and start
          your journey to automotive excellence.</p>

        <div class="mt-4 md:mt-0 md:mx-6 md:w-3/12 w-full">

          <!--Register-->
          <RouterLink class="text-2xl p-4 bg-sky-600 hover:bg-sky-500 rounded-lg block w-full text-center"
            to="/auth/register">Sign up
          </RouterLink>
          <p class="text-start text-sm pt-2 text-cyan-300">
            <RouterLink to="/auth/login">Already have an account?</RouterLink>
          </p>
          <!--navigate to the login/register-->
        </div>
      </div>
    </article>
  </BaseLayout>
</template>

<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { mapState } from 'pinia'

export default {
  components: {
    BaseLayout
  },
  computed: {
    ...mapState(useAuthStore, ['user'])
  }
}
</script>
