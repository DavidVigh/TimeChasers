import axios from 'axios'

export const http = axios.create({
    baseURL: "http://backend.timechasers.com/api",
    headers:{
        "Accept": "application/json",
        "Content-Type": "multipart/form-data" 
    }
})
