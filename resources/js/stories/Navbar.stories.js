import Navbar from '../components/Navbar.vue';

export default {
    title: 'Components/Navbar',
    component: Navbar,
}

const Template = (args, { argTypes }) => ({
    props: Object.keys(argTypes),
    components: { Navbar },
    setup() {
        return args
    },
    template: '<Navbar />',
})

export const props = Template.bind({})