<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    CalendarDays,
    ClipboardCheck,
    GraduationCap,
    MessageCircle,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';

const page = usePage();
const school = computed(() => page.props.school);
const schoolName = computed(
    () => school.value?.short_name || school.value?.name || page.props.name,
);

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="grid min-h-svh lg:grid-cols-[1.05fr_1fr]">
        <aside
            class="relative hidden overflow-hidden bg-primary px-10 py-12 text-primary-foreground lg:flex lg:flex-col lg:justify-between"
        >
            <div
                class="pointer-events-none absolute -top-32 -right-24 size-96 rounded-full border border-primary-foreground/10"
            />
            <div
                class="pointer-events-none absolute top-1/3 -right-10 size-72 rounded-full bg-primary-foreground/10 blur-2xl"
            />
            <div
                class="pointer-events-none absolute -bottom-40 -left-24 size-96 rounded-full bg-primary-foreground/5"
            />

            <div class="relative z-10 flex items-center gap-3">
                <div
                    class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary-foreground/10 ring-1 ring-primary-foreground/15"
                >
                    <img
                        v-if="school?.logo_url"
                        :src="school.logo_url"
                        :alt="school.name"
                        class="size-8 rounded-md object-cover"
                    />
                    <AppLogoIcon v-else class="size-6 fill-current" />
                </div>
                <div class="min-w-0">
                    <p class="truncate text-base font-semibold tracking-tight">
                        {{ schoolName }}
                    </p>
                    <p
                        class="text-[11px] font-medium tracking-[0.18em] text-primary-foreground/70 uppercase"
                    >
                        School management system
                    </p>
                </div>
            </div>

            <div class="relative z-10 max-w-md space-y-8">
                <div class="space-y-4">
                    <h2
                        class="text-3xl font-semibold tracking-tight text-balance"
                    >
                        A clearer view of every school day.
                    </h2>
                    <p
                        class="text-sm leading-relaxed text-pretty text-primary-foreground/75"
                    >
                        Keep records, timetables, attendance and results in one
                        place, and stay connected with the whole school
                        community.
                    </p>
                </div>

                <ul class="space-y-5">
                    <li class="flex items-start gap-3">
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary-foreground/10 ring-1 ring-primary-foreground/15"
                        >
                            <GraduationCap class="size-4" />
                        </span>
                        <div>
                            <p class="text-sm font-medium">
                                People and classes
                            </p>
                            <p class="text-xs text-primary-foreground/70">
                                Students, staff, families and enrolments.
                            </p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary-foreground/10 ring-1 ring-primary-foreground/15"
                        >
                            <CalendarDays class="size-4" />
                        </span>
                        <div>
                            <p class="text-sm font-medium">Academic calendar</p>
                            <p class="text-xs text-primary-foreground/70">
                                School years, terms and class timetables.
                            </p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary-foreground/10 ring-1 ring-primary-foreground/15"
                        >
                            <ClipboardCheck class="size-4" />
                        </span>
                        <div>
                            <p class="text-sm font-medium">
                                Attendance and results
                            </p>
                            <p class="text-xs text-primary-foreground/70">
                                Daily registers, assessments and report cards.
                            </p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary-foreground/10 ring-1 ring-primary-foreground/15"
                        >
                            <MessageCircle class="size-4" />
                        </span>
                        <div>
                            <p class="text-sm font-medium">Stay connected</p>
                            <p class="text-xs text-primary-foreground/70">
                                Announcements and direct messages.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>

            <p class="relative z-10 text-xs text-primary-foreground/60">
                Built for the way your school works.
            </p>
        </aside>

        <main
            class="flex min-h-svh flex-col items-center justify-center p-6 sm:p-10"
        >
            <div class="w-full max-w-sm">
                <Link
                    :href="home()"
                    class="mb-10 flex items-center gap-3 lg:hidden"
                >
                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary text-primary-foreground"
                    >
                        <img
                            v-if="school?.logo_url"
                            :src="school.logo_url"
                            :alt="school.name"
                            class="size-7 rounded-md object-cover"
                        />
                        <AppLogoIcon v-else class="size-5 fill-current" />
                    </div>
                    <span class="truncate text-sm font-semibold">{{
                        schoolName
                    }}</span>
                </Link>

                <div class="mb-8 space-y-2">
                    <p
                        class="text-xs font-semibold tracking-[0.18em] text-primary uppercase"
                    >
                        School portal
                    </p>
                    <h1
                        v-if="title"
                        class="text-2xl font-semibold tracking-tight text-balance"
                    >
                        {{ title }}
                    </h1>
                    <p
                        v-if="description"
                        class="text-sm text-pretty text-muted-foreground"
                    >
                        {{ description }}
                    </p>
                </div>

                <div class="rounded-2xl border bg-card p-6 shadow-card sm:p-8">
                    <slot />
                </div>

                <p class="mt-6 text-center text-xs text-muted-foreground">
                    Sign in with your school email address and password.
                </p>
            </div>
        </main>
    </div>
</template>
