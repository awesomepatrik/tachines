import Register from '../Page/Register.vue'

export default {
    title: 'Pages/Register',
    component: Register,
}

const Template = (args, { argTypes }) => ({
    props: Object.keys(argTypes),
    components: { Register },
    setup() {
        return args
    },
    template: `<register />`,
})

export const props = Template.bind({})