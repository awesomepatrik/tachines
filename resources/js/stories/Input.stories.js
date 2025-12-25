import Input from '../components/Fields/Input.vue';

export default {
    title: 'Forms/Input',
    component: Input,
}

const Template = (args, { argTypes }) => ({
    props: Object.keys(argTypes),
    components: { Input },
    setup() {
        return args
    },
    template: '<Input :type="type" :label="label" v-model="model" id="id" :error="error" :message="message" />',
})

export const props = Template.bind({})

props.args = {
    type: 'text',
    label: 'Email',
    model: 'email',
    id: 'field-email',
    error: true,
    message: 'Invalid email',
}