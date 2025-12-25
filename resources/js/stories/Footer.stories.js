import FooterLayout from '../components/Footer/FooterLayout.vue';

export default {
    title: 'Components/Footer',
    component: FooterLayout,
}

const Template = (args, { argTypes }) => ({
    props: Object.keys(argTypes),
    components: { FooterLayout },
    setup() {
        return args
    },
    template: `<footer-layout>
    </footer-layout>`,
})

export const props = Template.bind({})

props.args = {
}