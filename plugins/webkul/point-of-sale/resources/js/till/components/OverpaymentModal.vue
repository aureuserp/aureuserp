<script setup>
import { inject } from 'vue'
import TillModal from './TillModal.vue'

const till = inject('till')

const state = till.state
</script>

<template>
    <TillModal
        :heading="till.t('payment.overpayment-heading')"
        :open="Boolean(state.overpaymentConfirm)"
        width="max-w-md"
        content-class="pt-0!"
        @close="till.dismissOverpayment()"
    >
        <p class="text-sm text-gray-700 dark:text-gray-200">
            {{ state.overpaymentConfirm }}
        </p>

        <template #footer>
            <button
                type="button"
                class="flex min-h-11 flex-1 items-center justify-center rounded-lg border border-gray-200 bg-white text-sm font-medium text-gray-600 hover:bg-gray-50 active:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:active:bg-gray-700"
                @click="till.dismissOverpayment()"
            >
                {{ till.t('common.cancel') }}
            </button>

            <button
                type="button"
                class="flex min-h-11 flex-1 items-center justify-center rounded-lg bg-primary-600 text-sm font-semibold text-white hover:bg-primary-700"
                @click="till.confirmOverpayment()"
            >
                {{ till.t('common.confirm') }}
            </button>
        </template>
    </TillModal>
</template>
