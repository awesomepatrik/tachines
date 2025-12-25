<template>
    <div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="col-span-1 bg-white p-3">
                <h1 class="font-headline text-xl font-bold">{{$t('settings')}}</h1>
                <hr class="my-2"/>
                <ul class="my-3">
                    <li v-for="tab in tabs" :key="tab.route" class="">
                        <router-link :to="{ name: tab.route }" class="p-2 block font-headline" active-class="bg-[#1d4ed8] text-white">
                            <fa :icon="tab.icon" fixed-width/>
                            {{ tab.name }}
                        </router-link>
                    </li>
                </ul>
            </div>
            <div class="col-span-2 bg-white">
                <transition name="fade" mode="out-in">
                    <router-view/>
              </transition>
            </div>
        </div>
    </div>
    <!-- <div class="row m-10">
        <div class="col-md-3">
            <card :title="$t('settings')" class="settings-card">
                <ul class="nav flex-column nav-pills">
                    <li v-for="tab in tabs" :key="tab.route" class="nav-item">
                        <router-link :to="{ name: tab.route }" class="nav-link" active-class="active">
                            <fa :icon="tab.icon" fixed-width/>
                            {{ tab.name }}
                        </router-link>
                    </li>
                </ul>
            </card>
        </div>

        <div class="col-md-9 ">
            <transition name="fade" mode="out-in">
                <router-view/>
            </transition>
        </div>
    </div> -->
</template>

<script>
    export default {
        middleware: 'auth',
        mounted() {
            this.$store.dispatch("global/setLoading", false);
        },
        computed: {
            tabs() {
                return [
                    {
                        icon: 'user',
                        name: this.$t('profile'),
                        route: 'settings.profile'
                    },
                    {
                        icon: 'lock',
                        name: this.$t('password'),
                        route: 'settings.password'
                    }
                ]
            }
        }
    }
</script>

<style>
    .settings-card .card-body {
        padding: 0;
    }
</style>
