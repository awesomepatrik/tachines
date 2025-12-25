<template>
  <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
    <panel
      title="Sales Representative Info"
      wrapper-class="col-span-1 lg:col-span-12"
    >
      <form>
        <div
          class="
            col-span-1
            lg:col-span-12
            mb-2
            items-center
            xxs:my-5
            xs:my-5
            sm:my-5
            md:my-5
            lg:my-5
            xl:my-2
          "
        >
          <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="col-span-1 lg:col-span-2">
              <span class="text-md tracking-wide"> ID </span>
            </div>
            <div class="col-span-1 lg:col-span-5">
              <Input
                type="text"
                id="txtId"
                v-model="form.id"
                :disabled="true"
              />
            </div>
          </div>
        </div>

        <div
          class="
            col-span-1
            lg:col-span-12
            mb-2
            items-center
            xxs:my-5
            xs:my-5
            sm:my-5
            md:my-5
            lg:my-5
            xl:my-2
          "
        >
          <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="col-span-1 lg:col-span-2">
              <span class="text-md tracking-wide">Is Standard </span>
            </div>
            <div class="col-span-1 lg:col-span-5">
              <Select
                id="ddlStatus"
                @input="statusChange"
                v-model="status.selected"
                :options="status.options"
                label=""
              />
            </div>
          </div>
        </div>

        <div
          class="
            col-span-1
            lg:col-span-12
            mb-2
            items-center
            xxs:my-5
            xs:my-5
            sm:my-5
            md:my-5
            lg:my-5
            xl:my-2
          "
        >
          <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="col-span-1 lg:col-span-2">
              <span class="text-md tracking-wide">Name </span>
            </div>
            <div class="col-span-1 lg:col-span-7">
              <Input
                type="text"
                id="txtName"
                v-model="name"
                :error="form.errors().has('name')"
                :message="form.errors().get('name')"
              />
            </div>
          </div>
        </div>

        <div
          class="
            col-span-1
            lg:col-span-12
            mb-2
            items-center
            xxs:my-5
            xs:my-5
            sm:my-5
            md:my-5
            lg:my-5
            xl:my-2
          "
        >
          <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="col-span-1 lg:col-span-2">
              <span class="text-md tracking-wide">Email Address </span>
            </div>
            <div class="col-span-1 lg:col-span-7">
              <Input
                type="text"
                id="txtEmail"
                v-model="email"
                :error="form.errors().has('email')"
                :message="form.errors().get('email')"
              />
            </div>
          </div>
        </div>

        <div
          class="
            col-span-1
            lg:col-span-12
            mb-2
            items-center
            xxs:my-5
            xs:my-5
            sm:my-5
            md:my-5
            lg:my-5
            xl:my-2
          "
        >
          <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="col-span-1 lg:col-span-2">
              <span class="text-md tracking-wide">Phone No. </span>
            </div>
            <div class="col-span-1 lg:col-span-7">
              <Input
                type="text"
                id="txtPhone"
                v-model="phone"
                :error="form.errors().has('phone')"
                :message="form.errors().get('phone')"
              />
            </div>
          </div>
        </div>

        <div
          class="
            col-span-1
            lg:col-span-12
            mb-2
            items-center
            xxs:my-5
            xs:my-5
            sm:my-5
            md:my-5
            lg:my-5
            xl:my-2
          "
        >
          <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="col-span-1 lg:col-span-2">
              <span class="text-md tracking-wide">Mobile No. </span>
            </div>
            <div class="col-span-1 lg:col-span-7">
              <Input
                type="text"
                id="txtMobile_no"
                v-model="mobile_no"
                :error="form.errors().has('mobile_no')"
                :message="form.errors().get('mobile_no')"
              />
            </div>
          </div>
        </div>

        <div
          class="
            col-span-1
            lg:col-span-12
            mb-2
            items-center
            xxs:my-5
            xs:my-5
            sm:my-5
            md:my-5
            lg:my-5
            xl:my-2
          "
        >
          <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="col-span-1 lg:col-span-2">
              <span class="text-md tracking-wide">CVR No. </span>
            </div>
            <div class="col-span-1 lg:col-span-7">
              <Input type="text" id="txtCvr_no" v-model="cvr_no" />
            </div>
          </div>
        </div>

        <div
          class="
            col-span-1
            lg:col-span-12
            mb-2
            items-center
            xxs:my-5
            xs:my-5
            sm:my-5
            md:my-5
            lg:my-5
            xl:my-2
          "
        >
          <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="col-span-1 lg:col-span-2">
              <span class="text-md tracking-wide">Corporation </span>
            </div>
            <div class="col-span-1 lg:col-span-7">
              <Input type="text" id="txtCorporation" v-model="corporation" />
            </div>
          </div>
        </div>
      </form>
    </panel>
    <div
      class="
        col-span-1
        lg:col-span-12
        xxs:my-5
        xs:my-5
        sm:my-5
        md:my-5
        lg:my-5
        xl:my-2
      "
    >
      <div class="flex justify-end mt-3">
        <ButtonRed to="/dashboard/SalesReps" extra-css="mr-3">Cancel</ButtonRed>
        <ButtonBlue :handle-click="save">Save</ButtonBlue>
      </div>
    </div>
  </div>
</template>

<script>
import Input from "../../../components/Fields/Input";
import Select from "../../../components/Fields/Select";
import ImageUploader from "../../../components/Fields/ImageUploader";
import ButtonBlue from "../../../components/Button/ButtonBlue";
import ButtonRed from "../../../components/Button/ButtonRed";
import SingleImageUploader from "../../../components/Fields/SingleImageUploader";
import { mapGetters } from "vuex";
import form from "vuejs-form";
import Panel from "../../../components/Panel";

export default {
  name: "info",
  components: {
    Panel,
    SingleImageUploader,
    ButtonBlue,
    ButtonRed,
    ImageUploader,
    Select,
    Input,
  },
  data() {
    return {
      name: "",
      email: "",
      phone: "",
      mobile_no: "",
      cvr_no: "",
      corporation: "",
      form: form({
        id: this.$route.params.id,
        is_standard: false,
        name: "",
        email: "",
        phone: "",
        mobile_no: "",
        cvr_no: "",
        corporation: "",
      })
        .rules({
          name: "required",
          email: "required",
          phone: "required",
          mobile_no: "required",
        })
        .messages({
          "name.required": "Name is required!",
          "email.required": "Email is required!",
          "phone.required": "Phone No. is required!",
          "mobile_no.required": "Mobile No. is required!",
        }),
      status: {
        selected: "No",
        options: [
          { id: true, value: "Yes" },
          { id: false, value: "No" },
        ],
      },
    };
  },
  async mounted() {
    if (this.$route.params.id) {
      await this.getSalesRefInfo();
    }
    await this.$store.dispatch("global/setLoading", false);
  },
  methods: {
    async getSalesRefInfo() {
      await axios
        .post("/api/salesreps", { id: this.form.id })
        .then((response) => {
          if (response.data.success) {
            if(response.data.result != null) {
            this.status.selected =
              response.data.result.is_standard == 1 ? "Yes" : "No";
            this.form.is_standard = response.data.result.is_standard;
            this.name = response.data.result.name;
            this.email = response.data.result.email;
            this.phone = response.data.result.phone;
            this.mobile_no = response.data.result.mobile_no;
            this.cvr_no = response.data.result.cvr_no;
            this.corporation = response.data.result.corporation;
            } else {
            this.$toast.open({
              message: `<h2>Error!</h2> <p>Invalid Sales Rep</p>`,
              type: "error",
              position: "top-right",
            });
            this.$router.push({ name: "buyer.salesreps" });
            }
          } else {
            console.log(response.data.message);
          }
        })
        .catch((e) => {
          console.log(e);
        });
    },
    statusChange(e) {
      this.status.selected = e;
      this.form.is_standard = this.status.options.find((x) => x.value === e).id;
    },
    async save() {
      this.form.name = this.name;
      this.form.email = this.email;
      this.form.phone = this.phone;
      this.form.mobile_no = this.mobile_no;
      this.form.cvr_no = this.cvr_no;
      this.form.corporation = this.corporation;

      if (!this.form.validate().errors().any()) {
        await this.$store.dispatch("global/setLoading", true);
        await this.saveSalesRep();
        await this.$store.dispatch("global/setLoading", false);
      } else {
        window.scrollTo(0, 0);
      }
    },
    async saveSalesRep() {
      await axios
        .post("/api/salesrep/save", this.form.all())
        .then(async (response) => {
          if (response.data.success) {
            this.form.id = response.data.result.id;
            this.$toast.open({
              message: `<h2>Success!</h2> <p>${response.data.message}</p>`,
              type: "success",
              position: "top-right",
            });
            this.$router.push({ name: "buyer.salesreps" });
          } else {
            this.$toast.open({
              message: `<h2>Error!</h2> <p>${response.data.message}</p>`,
              type: "error",
              position: "top-right",
            });
          }
        })
        .catch((e) => {
          this.$toast.open({
            message: `<h2>Error!</h2> <p>${e}</p>`,
            type: "error",
            position: "top-right",
          });
        });
    },
  },
  computed: {
    ...mapGetters({
      token: "auth/token",
    }),
  },
};
</script>

<style scoped>
</style>