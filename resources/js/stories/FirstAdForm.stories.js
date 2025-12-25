import FirstAdForm from '../Page/FirstAdForm.vue'

export default {
    title: 'Pages/FirstAdForm',
    component: FirstAdForm,
}

const Template = (args, { argTypes }) => ({
    props: Object.keys(argTypes),
    components: { FirstAdForm },
    setup() {
        return args
    },
    template: `<first-ad-form />`,
})

export const props = Template.bind({})