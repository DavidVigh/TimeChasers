import { createRouter, createWebHistory } from 'vue-router'
import { routes } from 'vue-router/auto-routes'
import { useAuthStore } from '@stores/AuthStore.mjs'

export const router = createRouter({
  history: createWebHistory(),
  linkActiveClass: 'active',
  routes
})

router.beforeEach(async (to, from) => {
  await useAuthStore().getUser();
  if(useAuthStore().user && (to.path == "/auth/login" || to.path == "/auth/register")){
      return { path: "/"}
  }
  if(to.path.startsWith("/manage") && (!useAuthStore().user || useAuthStore().user.role != "admin")){
    return { path: "/"}
  }
});