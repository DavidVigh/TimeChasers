import { defineStore } from 'pinia'
import { http } from '@utils/http.mjs'
import { router } from '@/router/index.js'

export const useAuthStore = defineStore('authStore', {
    state(){
        return{
            user: null,
        }
    },
    actions:{
        async login(data){
            const resp = await http.post('/login', data)
            this.user = resp.data.data
            localStorage.setItem('token', resp.data.token)
            router.push({path:"/"})
        },
        async logout(){
            await http.post('/logout', {}, {
                headers: {
                  Authorization: `Bearer ${localStorage.getItem('token')}`,
                },
            });
            this.user = null
            localStorage.removeItem('token')
            router.push({path:"/"}) 
        },
        async getUser(){
            if(this.user == null && localStorage.getItem('token')){
                try{
                    const resp = await http.get('/user', {
                        headers: {
                          Authorization: `Bearer ${localStorage.getItem('token')}`,
                        },
                    });
                    this.user = resp.data
                } catch {
                    localStorage.removeItem('token')
                }
            }
        }
    }
})