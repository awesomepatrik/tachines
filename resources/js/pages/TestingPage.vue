<template>
    <table-list :enable-select="true" @tick="ticked" :columns="columns" :data="data" :actions="actions"/>
</template>

<script>
    import TableList from "../components/Table/TableList";
    export default {
        name: "TestingPage",
        components: {TableList},
        data(){
            return {
                columns:[
                    {
                        name : 'name',
                        text : 'Name',

                    },
                    {
                        name : 'email',
                        text : 'Email',
                    },
                    {
                        text : 'Combination',
                        render:(row,index) =>{
                            return `<p>${row.name}</p>
                                    <p>${row.email}</p>
`
                        }
                    }
                ],
                data:[
                    {
                        name:'Patrik Patal',
                        email:'pp@leancurve.com'
                    },
                    {
                        name:'Patrik Pat3l',
                        email:'pp@leancurve.com'
                    },
                    {
                        name:'Cromuel Limbojan',
                        email:'cl@leancurve.com'
                    }
                ],
                actions:[
                    {
                        text: 'Edit',
                        class: '',
                        action : (row, index) => {
                            //take action
                            this.edit(row);
                        }
                    }
                ]
            }
        },
        mounted(){
            this.$store.dispatch('global/setLoading', false);
        },
        methods:{
            ticked(e){
                console.log(e)
            },
            edit(item){
                console.log(item);
            }
        }
    }
</script>

<style scoped>

</style>