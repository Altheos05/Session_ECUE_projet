<template>
  <TransitionRoot appear :show="isOpen" as="template">
    <Dialog as="div" @close="closeModal" class="relative z-50">
      <TransitionChild
        as="template"
        enter="duration-300 ease-out"
        enter-from="opacity-0"
        enter-to="opacity-100"
        leave="duration-200 ease-in"
        leave-from="opacity-100"
        leave-to="opacity-0"
      >
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" />
      </TransitionChild>
      <div class="fixed inset-0 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center">
          <TransitionChild
            as="template"
            enter="duration-300 ease-out"
            enter-from="opacity-0 scale-95"
            enter-to="opacity-100 scale-100"
            leave="duration-200 ease-in"
            leave-from="opacity-100 scale-100"
            leave-to="opacity-0 scale-95"
          >
            <DialogPanel
              class="w-full max-w-md transform overflow-hidden rounded-lg bg-dark-card border border-dark-border p-6 text-left align-middle shadow-xl transition-all"
              :class="{ 'max-w-lg': size === 'lg', 'max-w-xl': size === 'xl', 'max-w-2xl': size === '2xl' }"
            >
              <div class="flex items-start justify-between">
                <DialogTitle as="h3" class="text-lg font-semibold leading-6 text-blanc-ci">
                  {{ title }}
                </DialogTitle>
                <button
                  @click="closeModal"
                  class="text-blanc-ci-soft hover:text-blanc-ci focus:outline-none"
                >
                  <XMarkIcon class="h-5 w-5" />
                </button>
              </div>
              <div class="mt-4">
                <slot></slot>
              </div>
              <div v-if="$slots.footer" class="mt-6 flex justify-end space-x-3">
                <slot name="footer"></slot>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';
import {
  TransitionRoot,
  TransitionChild,
  Dialog,
  DialogPanel,
  DialogTitle,
} from '@headlessui/vue';
import { XMarkIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
  isOpen: {
    type: Boolean,
    required: true
  },
  title: {
    type: String,
    default: 'Modal'
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg', 'xl', '2xl'].includes(value)
  }
});

const emit = defineEmits(['close']);

const closeModal = () => {
  emit('close');
};
</script>