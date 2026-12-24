
<script setup>
    import { Head, useForm , Link} from '@inertiajs/vue3';

    const form = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = () => {
        form.post('login');
    };
</script>
<template>
    <Head title="Login" />

    <div class="container-fluid min-vh-100 d-flex justify-content-center align-items-center bg-light">
        <div class="card shadow border-0 rounded-4" style="width: 100%; max-width: 420px;">
            <div class="card-body p-4 p-md-5">

                <h3 class="text-center fw-bold mb-2">Welcome Back</h3>
                <p class="text-center text-muted mb-4">
                    Sign in to your account
                </p>

                <form @submit.prevent="submit">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input
                            type="email"
                            class="form-control form-control-lg"
                            v-model="form.email"
                            placeholder="Enter your email"
                        />
                        <div v-if="form.errors.email" class="text-danger small mt-1">
                            {{ form.errors.email }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input
                            type="password"
                            class="form-control form-control-lg"
                            v-model="form.password"
                            placeholder="Enter your password"
                        />
                        <div v-if="form.errors.password" class="text-danger small mt-1">
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                v-model="form.remember"
                                id="remember"
                            />
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>
                    </div>

                    <div class="text-center mt-3">

                        <span class="text-muted">
                            Don't have an account?
                        </span>

                        <Link
                            href="/registerpage"
                            class="btn btn-link text-decoration-none fw-semibold"
                        >
                            Register Now
                        </Link>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary btn-lg w-100"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Signing in...' : 'Sign In' }}
                    </button>

                </form>

            </div>
        </div>
    </div>
</template>