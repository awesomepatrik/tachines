<template>
  <div class="grid grid-cols-1 lg:grid-cols-3 xl:grid-cols-3 gap-4">
    <div
      class="col-span-1 lg:col-span-2 xl:col-span-2 mb-20 flex flex-col pb-10"
    >
      <div class="bg-white mb-10 pb-10">
        <h1 class="form-title">
          Ads Boost Overview
        </h1>
        <div class="flex items-center justify-center w-full p-4 mx-auto">
          <div class="overflow-x-auto w-full">
            <!-- Table -->
            <table
              class="mx-auto max-w-4xl w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden"
            >
              <thead class="bg-gray-50">
                <tr class="text-gray-600 text-left">
                  <th class="font-semibold text-sm uppercase px-6 py-4"></th>
                  <th class="font-semibold text-sm uppercase px-6 py-4">
                    Equipment
                  </th>
                  <th class="font-semibold text-sm uppercase px-6 py-4">
                    Valid From - Till
                  </th>
                  <th
                    class="font-semibold text-sm uppercase px-6 py-4 text-center"
                  >
                    Package
                  </th>
                  <th
                    class="font-semibold text-sm uppercase px-6 py-4 text-center"
                  >
                    Price
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <tr v-for="item in advertisements" v-bind:key="item.id">
                  <td class="px-6 py-3">
                    <input
                      type="checkbox"
                      v-model="item.selected"
                      v-bind:id="item.id"
                      @input="
                        advertisementsToPay({
                          packageID: item.package_type,
                          userID: item.user.id,
                          adsID: item.id,
                          selected: item.selected,
                          package_duration: item.package_duration,
                          type: 'check',
                        })
                      "
                    />
                  </td>
                  <td class="px-6 py-3">
                    <div class="flex items-center space-x-3">
                      <div class="inline-flex w-10 h-10">
                        <img
                          class="w-10 h-10 object-cover rounded-full"
                          :src="
                            item.images.length > 0
                              ? item.images[0].image_url
                              : ''
                          "
                        />
                      </div>
                      <div>
                        <p class="">
                          {{ item.brand.name }}
                        </p>
                        <p
                          class="text-gray-500 text-sm font-semibold tracking-wide"
                        >
                          {{ item.model }}
                        </p>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-3 text-center">
                    <p class="">{{ item.package_start_date }}</p>
                    -
                    <p class="">
                      {{ item.package_expiration_date }}
                    </p>
                  </td>
                  <td class="px-15 py-3 text-center">
                    <RoundedSelectCustom
                      :advertisement="item"
                      :options="prodpackage.options"
                      :value="item.package_type"
                      @input="advertisementsToPay"
                    />
                  </td>
                  <td class="px-6 py-3 text-center">
                    {{ item.package_currency + " " + item.package_price }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <infinite-loading @infinite="infiniteHandler" ref="InfiniteLoading">
          <span slot="no-more">
            <!-- <div class="flex justify-center -m-14 pb-10">
              <div class="my-10 pt-7">
                <span class="text-gray-600 text-center py-3"
                  >End of results</span
                >
              </div>
            </div> -->
          </span>
          <span slot="no-results">
            <!-- <div class="flex justify-center -m-14 pb-10">
              <div class="my-10">
                <span class="text-gray-600 text-center py-3">No result</span>
              </div>
            </div> -->
          </span>
        </infinite-loading>

        <div class="flex items-center justify-center mb-5">
          <button-blue extra-css="mr-3" :handle-click="backToList"
            >Back
          </button-blue>
          <button-blue extra-css="ml-3" :handle-click="checkout"
            >Proceed to Payment
          </button-blue>
        </div>

        <hr class="mt-5" />
        <div class="flex flex-col mb-5 mt-3">
          <div class="flex-row flex justify-start items-center pl-4 mt-2">
            <span class="text-sm mr-2 subpixel-antialiased font-bold"
              >Total Paid :</span
            >
            <span class="text-sm subpixel-antialiased font-bold"
              >{{ totals.totalSelectedQty }} / {{ totals.totalQty }}</span
            >
          </div>

          <div class="flex-row flex justify-end items-center pr-4 mt-2">
            <span class="text-sm mr-2 subpixel-antialiased font-bold"
              >Sub-total :</span
            >
            <span class="text-sm subpixel-antialiased font-bold">{{
              totals.subTotal
            }}</span>
          </div>

          <div class="flex-row flex justify-end items-center pr-4 mt-2">
            <span class="text-sm mr-2 subpixel-antialiased font-bold"
              >VAT 21%:</span
            >
            <span class="text-sm subpixel-antialiased font-bold">{{
              totals.vat
            }}</span>
          </div>

          <div class="flex-row flex justify-end items-center pr-4 mt-2">
            <span class="text-sm mr-2 subpixel-antialiased font-bold"
              >Grand Total:</span
            >
            <span class="text-sm subpixel-antialiased font-bold">{{
              totals.grandTotal
            }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-span-1">
      <div class="bg-white mb-3">
        <h2 class="form-right-title">
          Place your advertisement
        </h2>

        <div class="form-right-steps">
          <div class="form-right-step-checked relative mr-5 w-6 pb-10">
            <div
              class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10"
            >
              <Check :width="14" :height="14" />
            </div>
            <div
              class="line w-0.5 bg-blue-700 absolute h-full z-0 left-0 right-0 mx-auto"
            ></div>
          </div>
          <div class="font-bold">
            <p>Choose your Ad to Boost</p>
          </div>
        </div>
        <div class="form-right-steps">
          <div class="relative mr-5 w-6 pb-10">
            <div
              class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10"
            >
              <span class="text-white font-bold">2</span>
            </div>
          </div>
          <div class="font-bold">
            <p>Payment</p>
          </div>
        </div>
      </div>
      <div class="bg-white pl-8 pb-5 pr-8 mb-10">
        <h2 class="form-right-title-2">
          Advertisement quality
        </h2>
        <p class="text-sm">
          Fill out as much details as possible to improve the visibility of the
          advertisement!
        </p>
        <div class="form-progress-bar-container">
          <ProgressBar :progress="100" />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ButtonBlue from "../../components/Button/ButtonBlue.vue";
import Check from "../../components/Svg/Check.vue";
import ProgressBar from "../../components/ProgressBar.vue";
import Facebook from "../../components/Svg/Facebook.vue";
import Twitter from "../../components/Svg/Twitter.vue";
import Link from "../../components/Svg/Link.vue";
import Instagram from "../../components/Svg/Instagram.vue";
import CardWrapper from "../../components/Card/CardWrapper.vue";
import CardSpecs from "../../components/Card/CardSpecs.vue";
import CardThumb from "../../components/Card/CardThumb.vue";
import CardButtons from "../../components/Card/CardButtons";
import CardBody from "../../components/Card/CardBody.vue";
import CardFooter from "../../components/Card/CardFooter.vue";
import ButtonBlack from "../../components/Button/ButtonBlack.vue";
import { mapGetters } from "vuex";
import Select from "../../components/Fields/Select";
import RoundedSelectCustom from "../../components/Fields/RoundedSelectCustom.vue";
import { loadStripe } from "@stripe/stripe-js";
import moment from "moment";
import RoundedSelect from "../../components/Fields/RoundedSelect";
import * as globals from "../../constants/advertisement";
import InfiniteLoading from "vue-infinite-loading";

export default {
  data: () => ({
    images: [],
    videoUrl: null,
    advertisements: [],
    page: 1,
    count: 10,
    form_data: {
      search: "",
      count: "10",
      filter: {
        category: "",
        brand: "",
        currency_id: "",
        subcategory: "",
        boosted: 1,
      },
    },
    payments: [],
    totals: {
      subTotal: 0,
      vat: 0,
      grandTotal: 0,
      totalQty: 0,
      totalSelectedQty: 0,
    },
    prodpackage: {
      selected: 1,
      options: [],
    },
    checked: false,
    publishableKey: globals.STRIPE_PUBLISHABLE_KEY,
    secretKey: globals.STRIPE_SECRET_KEY,
    taxRates: globals.STRIPE_TAX_RATES,
    loading: false,
    lineItems: [],
    successURL: globals.STRIPE_SUCCESSBOOST_URL,
    cancelURL: globals.STRIPE_CANCELBOOST_URL,
    stripePromise: "",
  }),
  components: {
    RoundedSelect,
    RoundedSelectCustom,
    Select,
    Check,
    Facebook,
    Twitter,
    Link,
    Instagram,
    ButtonBlue,
    ProgressBar,
    CardWrapper,
    CardBody,
    CardFooter,
    CardSpecs,
    CardThumb,
    CardButtons,
    ButtonBlack,
    loadStripe,
    InfiniteLoading,
  },
  computed: {
    ...mapGetters({
      payload: "advertisement/payload",
    }),
  },
  created() {
    if (this.$refs.InfiniteLoading) {
      this.$refs.InfiniteLoading.stateChanger.reset();
    }
  },
  methods: {
    nextForm() {
      this.advertisements.forEach((value, index) => {
        if (value.selected == true && value.package_type != 0) {
          var config = {
            method: "post",
            url: "/api/payments/success_boost",
            headers: {
              "Content-Type": "application/json",
            },
            data: JSON.stringify({
              client_id: value.user.id,
              advertisement_id: value.id,
              package_type: value.package_type,
              ref_no: this.$route.query.session_id,
              paid: true,
            }),
          };

          axios(config)
            .then((response) => {})
            .catch((reason) => {
              this.error = reason;
            });
        }
      });

      var sessionID = this.$route.query.session_id;
      var secretKey = this.secretKey;
      var configSession = {
        method: "get",
        url: "https://api.stripe.com/v1/checkout/sessions/" + sessionID,
        headers: {
          Authorization: "Bearer " + secretKey,
        },
      };

      axios(configSession)
        .then(function (response) {
          var configReceipt = {
            method: "post",
            url:
              "https://api.stripe.com/v1/payment_intents/" +
              response.data.payment_intent,
            headers: {
              Authorization: "Bearer " + secretKey,
            },
          };

          axios(configReceipt)
            .then(function (response) {
              var configSendReceipt = {
                method: "post",
                url: "/api/sendreceipt",
                headers: {
                  "Content-Type": "application/json",
                },
                data: JSON.stringify({
                  email: response.data.charges.data[0].receipt_email,
                  title: "Receipt from Tachines",
                  message:
                    '<h2>Below is your Stripe receipt link</h2><p><a href="' +
                    response.data.charges.data[0].receipt_url +
                    '">' +
                    response.data.charges.data[0].receipt_url +
                    "</a></p><p>&nbsp;</p>",
                }),
              };
              axios(configSendReceipt)
                .then((response) => {})
                .catch((reason) => {
                  this.error = reason;
                });
            })
            .catch(function (error) {
              console.log(error);
            });
        })
        .catch(function (error) {
          console.log(error);
        });

      this.$router.push({ name: "dealer.CreatedAds" });
    },
    async checkout() {
      var taxRates = this.taxRates;
      var forPayment = [];
      let filteredData = this.advertisements.filter(
        (item) => item.selected === 1 && item.package_type != 0
      );

      const adsCount = await this.getTotalAdsPaidCount();

      if (adsCount.data.result.data.length + filteredData.length <= 10) {
        this.advertisements.reduce(function (res, value) {
          if (value.selected == true && value.package_type != 0) {
            if (!res[value.package_api_price_id]) {
              res[value.package_api_price_id] = {
                price: value.package_api_price_id,
                quantity: 0,
                tax_rates: taxRates,
              };
              forPayment.push(res[value.package_api_price_id]);
            }
            res[value.package_api_price_id].quantity += 1;
          }
          return res;
        }, {});

        this.lineItems = forPayment;
        // You will be redirected to Stripe's secure checkout page
        if (forPayment.length > 0) {
          this.$store.dispatch("global/setLoading", true);

          const stripe = await loadStripe(this.publishableKey);

          var qs = require("qs");
          var data = qs.stringify({
            payment_method_types: ["card"],
            line_items: this.lineItems,
            mode: "payment",
            success_url: this.successURL,
            cancel_url: this.cancelURL,
          });
          var config = {
            method: "post",
            url: "https://api.stripe.com/v1/checkout/sessions",
            headers: {
              Authorization: "Bearer " + this.secretKey,
              "Content-Type": "application/x-www-form-urlencoded",
            },
            data: data,
          };

          axios(config)
            .then(function (response) {
              const sessionx = response.data;
              stripe.redirectToCheckout({ sessionId: sessionx.id });
            })
            .catch(function (error) {
              console.log(error);
            });
        } else {
          this.$toast.open({
            message:
              "<h2>Unable to perform payment!</h2> <p>Please select an ad with package.</p> ",
            type: "error",
            position: "top-right",
          });
        }
      } else {
        this.$toast.open({
          message:
            "<h2>Unable to perform payment!</h2> <p>You have already exceeded the maximum paid (10 ads).</p> ",
          type: "error",
          position: "top-right",
        });
      }
    },
    backToList() {
      this.$router.push({ name: "dealer.CreatedAds" });
    },
    async computeTotal(items) {
      const adsCount = await this.getTotalAdsPaidCount();
      let filteredData = items.filter(
        (item) => item.selected === 1 && item.package_type != 0
      );

      this.totals.totalSelectedQty =
        adsCount.data.result.data.length + filteredData.length;
      this.totals.totalQty = 10;

      let totalAmount = 0;
      this.totals.subTotal = (0.0).toFixed(2);
      this.totals.vat = (0.0).toFixed(2);
      this.totals.grandTotal = (0.0).toFixed(2);

      filteredData.forEach(function (item) {
        totalAmount = totalAmount + parseFloat(item.package_price);
      });

      if (filteredData.length > 0) {
        let vat = (totalAmount * 21) / 100;
        this.totals.subTotal =
          filteredData[0].package_currency + " " + totalAmount.toFixed(2);
        this.totals.vat =
          filteredData[0].package_currency + " " + vat.toFixed(2);
        this.totals.grandTotal =
          filteredData[0].package_currency +
          " " +
          (totalAmount + vat).toFixed(2);
      }
    },
    async getTotalAdsPaidCount() {
      const response = await axios.post("/api/dealer/ads", {
        search: "",
        count: this.count,
        filter: {
          category: "",
          brand: "",
          currency_id: "",
          subcategory: "",
          boosted: "1",
        },
      });

      return response;
    },

    async infiniteHandler($state) {
      var config = {
        method: "post",
        url: "/api/dealer/ads?page=" + this.page,
        headers: {
          "Content-Type": "application/json",
        },
        data: JSON.stringify(this.form_data),
      };

      await axios(config)
        .then((response) => {
          if (response.data.result.data.length) {
            this.page += 1;
            this.count += 10;
            this.advertisements.push(...response.data.result.data);
            this.computeTotal(this.advertisements);
            $state.loaded();
          } else {
            $state.complete();
          }
        })
        .catch((reason) => {
          this.error = reason;
        })
        .finally(() => {
          this.$store.dispatch("global/setLoading", false);
        });
    },

    async getUnpaidAdvertisements() {
      await axios
        .post("/api/dealer/ads", {
          search: "",
          count: this.count,
          filter: this.form_data.filter,
        })
        .then((response) => {
          if (response.data.success) {
            this.advertisements = response.data.result.data;
            this.computeTotal(response.data.result.data);
          } else {
            console.log(response.data.message);
          }
        })
        .catch((e) => {
          console.log(e);
        });
    },
    async advertisementsToPay(event) {
      this.$store.dispatch("global/setLoading", true);
      var dt = new Date();

      var config = {
        method: "post",
        url: "/api/payments",
        headers: {
          "Content-Type": "application/json",
        },
        data: JSON.stringify({
          selected: event.type == "check" ? !event.selected : event.selected,
          client_id: event.userID,
          advertisement_id: event.adsID,
          package_type: event.packageID ? event.packageID : 0,
          payment_type: 1,
          ref_no: "0",
          expiration_date: event.packageID
            ? moment(dt).add(event.package_duration, "M").format("YYYY-MM-DD")
            : null,
          expired: "0",
          is_boost: 1,
        }),
      };

      axios(config)
        .then((response) => {
          this.getUnpaidAdvertisements();
          this.$store.dispatch("global/setLoading", false);
        })
        .catch((reason) => {
          this.error = reason;
          this.$store.dispatch("global/setLoading", false);
        });
    },
    async getProductList() {
      var config = {
        method: "post",
        url: "/api/packages",
        headers: {
          "Content-Type": "application/json",
        },
        data: JSON.stringify({
          filter: {
            id: "",
            name: "",
          },
        }),
      };

      axios(config)
        .then((response) => {
          this.prodpackage.options = response.data.result;
        })
        .catch((reason) => {
          this.error = reason;
        });
    },
  },
  async mounted() {
    await this.getProductList();
    if (this.$route.query.session_id) {
      this.count = 1000;
      await this.getUnpaidAdvertisements();
      let filteredData = this.advertisements.filter(
        (item) => item.selected === 1 && item.package_type != 0
      );

      this.$store.dispatch("advertisement/setCurrentPaidAds", filteredData);
      this.nextForm();
    }
    this.$store.dispatch("global/setLoading", false);
  },
};
</script>
