import Logo from '../components/Logo.vue';

export default {
    title: 'Components/Logo',
    component: Logo,
}

const Template = (args, { argTypes }) => ({
    props: Object.keys(argTypes),
    components: { Logo },
    setup() {
        return args
    },
    template: '<logo :dark="dark" :width="width" :height="height" :logo-class="logoClass" />',
})

export const props = Template.bind({})

props.args = {
    width: 100,
    height: 100,
    logoClass: 'block p-10',
    dark: false,
}