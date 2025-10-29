<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
      <div class="bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <div class="mb-6">
          <h3 class="text-xl font-bold text-white mb-2">{{ title }}</h3>
          <p class="text-gray-100">
            {{ message }}
          </p>
        </div>
        
        <div class="flex justify-end space-x-3">
            <button @click="handleCancel" class="bg-blue-600 text-white px-4 py-2 rounded-lg mr-2">{{ cancelText }}</button>
            <button @click="handleConfirm"  class="bg-red-500 text-white px-4 py-2 rounded-lg">{{ confirmText }}</button>
        </div>
      </div>
    </div>
  </template>
  <script>
  export default {
    props: {
      message: {
        type: String,
        required: true
    },
      show: {
        type: Boolean,
        required: true
      },
      title: {
        type: String,
        default: 'Confirmation'
      },
      confirmText: {
        type: String,
        default: 'Yes'
      },
      cancelText: {
        type: String,
        default: 'No'
      }
    },
    methods: {
      handleConfirm() {
        this.$emit('confirm')
        this.$emit('update:show', false)
      },
      handleCancel() {
        this.$emit('cancel')
        this.$emit('update:show', false)
      }
    }
  }
  </script>