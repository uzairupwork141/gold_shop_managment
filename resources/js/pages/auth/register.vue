 
<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register', {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<template>
    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-light py-5">

        <div class="card shadow border-0 rounded-4 w-100" style="max-width: 480px;">

            <!-- Header -->
            <div class="card-header bg-primary text-white text-center py-4 border-0 rounded-top-4">

                <h3 class="fw-bold mb-1">
                    Gold Shop Management
                </h3>

                <p class="mb-0">
                    Create Your Account
                </p>

            </div>

            <!-- Form -->
            <div class="card-body p-4 p-md-5">

                <h4 class="fw-bold text-center mb-1">
                    Register
                </h4>

                <p class="text-muted text-center mb-4">
                    Enter your details to create an account.
                </p>

                <form @submit.prevent="submit">

                    <!-- Name -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Full Name
                        </label>

                        <input
                            type="text"
                            class="form-control form-control-lg"
                            :class="{ 'is-invalid': form.errors.name }"
                            v-model="form.name"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            required
                        >

                        <div class="invalid-feedback">
                            {{ form.errors.name }}
                        </div>

                    </div>

                    <!-- Email -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Email Address
                        </label>

                        <input
                            type="email"
                            class="form-control form-control-lg"
                            :class="{ 'is-invalid': form.errors.email }"
                            v-model="form.email"
                            placeholder="example@gmail.com"
                            autocomplete="email"
                            required
                        >

                        <div class="invalid-feedback">
                            {{ form.errors.email }}
                        </div>

                    </div>

                    <!-- Password -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Password
                        </label>

                        <div class="input-group input-group-lg">

                            <input
                                :type="showPassword ? 'text' : 'password'"
                                class="form-control"
                                :class="{ 'is-invalid': form.errors.password }"
                                v-model="form.password"
                                placeholder="Create a password"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                @click="showPassword = !showPassword"
                            >
                                {{ showPassword ? 'Hide' : 'Show' }}
                            </button>

                        </div>

                        <div
                            v-if="form.errors.password"
                            class="text-danger small mt-1"
                        >
                            {{ form.errors.password }}
                        </div>

                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Confirm Password
                        </label>

                        <div class="input-group input-group-lg">

                            <input
                                :type="showConfirmPassword ? 'text' : 'password'"
                                class="form-control"
                                :class="{ 'is-invalid': form.errors.password_confirmation }"
                                v-model="form.password_confirmation"
                                placeholder="Confirm your password"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                @click="showConfirmPassword = !showConfirmPassword"
                            >
                                {{ showConfirmPassword ? 'Hide' : 'Show' }}
                            </button>

                        </div>

                        <div
                            v-if="form.errors.password_confirmation"
                            class="text-danger small mt-1"
                        >
                            {{ form.errors.password_confirmation }}
                        </div>

                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="btn btn-primary btn-lg w-100 fw-semibold"
                        :disabled="form.processing"
                    >
                        <span v-if="form.processing">
                            Creating Account...
                        </span>

                        <span v-else>
                            Create Account
                        </span>
                    </button>

                </form>

                <!-- Login Link -->
                <div class="text-center mt-4">

                    <span class="text-muted">
                        Already have an account?
                    </span>

                    <Link
                        href="/login"
                        class="text-primary fw-semibold text-decoration-none ms-1"
                    >
                        Login
                    </Link>

                </div>

            </div>

            <!-- Footer -->
            <div class="card-footer text-center bg-white border-0 pb-4">

                <small class="text-muted">
                    © 2026 Gold Shop Management System
                </small>

            </div>

        </div>

    </div>
</template>
