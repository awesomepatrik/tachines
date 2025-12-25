import * as types from '../mutation-types'
// state
export const state = {
    payload: {
        id: "",
        user_id: "",
        category: "",
        category_id: 6,
        brand: "",
        currency_id: 0,
        opbygning: "",
        year: "",
        mileage: "",
        weight: "",
        model: "",
        stelnr: "",
        aksel: "",
        refnr: "",
        price: "",
        date_registered: "",
        description: "",
        details: [
            {
                category: "Registrering",
                ad_details: [
                    {
                        label: "Date Registered",
                        value: "",
                        text_translation:"date_registered",
                    },
                    {
                        label: "Last Sight",
                        value: "",
                        text_translation:"last_sight",
                    },
                    {
                        label: "Chassis Number",
                        value: "",
                        text_translation:"chassis_number",
                    },
                    {
                        label: "Ref. nr.",
                        value: "",
                        text_translation:"ref_no",
                    },
                    {
                        label: "Registration Number",
                        value: "",
                        text_translation:"registration_number",
                    }
                ]
            },
            {
                category: "Structural information",
                text_translation:"structural_information",
                ad_details: [
                    {
                        label: "Net Weight",
                        value: "",
                        text_translation:"net_weight_structure",
                    },
                    {
                        label: "Lastevne",
                        value: ""
                    },
                    {
                        label: "Total weight",
                        value: "",
                        text_translation:"total_weight_structure",
                    },
                    {
                        label: "Wheelbase",
                        value: "",
                        text_translation:"wheel_base",
                    },
                    {
                        label: "Shaft pressure",
                        value: "",
                        text_translation:"shaft_pressure",
                    },
                    {
                        label: "Bogie",
                        value: ""
                    }
                ]
            },
            {
                category: "Engine and Gearbox",
                text_translation:"engine_and_gearbox",
                ad_details: [
                    {
                        label: "HK",
                        value: "",
                        text_translation:"hk",
                    },
                    {
                        label: "Type of Gearbox",
                        value: "",
                        text_translation:"type_of_gearbox",
                    },
                    {
                        label: "Euro Type",
                        value: ""
                    },
                    {
                        label: "Tank Number",
                        value: "",
                        text_translation:"tank_number",
                    },
                    {
                        label: "Tank Size",
                        value: "",
                        text_translation:"tank_size",
                    },
                ]
            },
            {
                category: "Cabin",
                text_translation:"cabin",
                ad_details: [
                    {
                        label: "Cabinet Type",
                        value: "",
                        text_translation:"cabinet_type",
                    },
                    {
                        label: "Equipment Package",
                        value: "",
                        text_translation:"equipment_package",
                    }
                ]
            },
            // {
            //     category: "Lastrum",
            //     ad_details: [
            //         {
            //             label: "Bund",
            //             value: ""
            //         },
            //         {
            //             label: "Ind.width",
            //             value: ""
            //         },
            //         {
            //             label: "Ind.length",
            //             value: ""
            //         },
            //         {
            //             label: "Ind.height",
            //             value: ""
            //         },
            //         {
            //             label: "Udv.width",
            //             value: ""
            //         },
            //         {
            //             label: "Udv.length",
            //             value: ""
            //         },
            //         {
            //             label: "Udv.height",
            //             value: ""
            //         },
            //         {
            //             label: "Tip",
            //             value: ""
            //         }
            //     ]
            // }
        ],
        bucketUrl: 'https://tachines-s3-dev.s3.ap-southeast-1.amazonaws.com/',
        stateImages: [],
        images: [],
        video_url: '',
        selected: false,
        paid: false,
        condition: "",
        location: "",
        ad_type: "",
        sales_rep_id: ""

    },
    searchKeyword: '',
    currentPaidAds: []

}

// getters
export const getters = {
    payload: state => state.payload,
    searchKeyword: state => state.searchKeyword,
    currentPaidAds: state => state.currentPaidAds,
}

// mutations
export const mutations = {
    [types.SET_ADVERTISEMENT](state, advertisement) {
        state.payload = advertisement
    },
    [types.SET_SEARCH_KEYWORD](state, keyword) {
        state.searchKeyword = keyword
    },
    [types.CURRENT_PAID_ADS](state, ads) {
        state.currentPaidAds = ads
    },
    [types.CLEAR_ADS_PAYLOAD](state) {
        let payload = {
            id: "",
            category: "",
            category_id: 6,
            brand: "",
            currency_id: 0,
            opbygning: 0,
            year: "",
            mileage: "",
            weight: "",
            model: "",
            stelnr: "",
            aksel: "",
            refnr: "",
            price: "",
            date_registered: "",
            description: "",
            details: [
                {
                    category: "Registrering",
                    ad_details: [
                        {
                            label: "Date Registered",
                            value: "",
                            text_translation:"date_registered",
                        },
                        {
                            label: "Last Sight",
                            value: "",
                            text_translation:"last_sight",
                        },
                        {
                            label: "Chassis Number",
                            value: "",
                            text_translation:"chassis_number",
                        },
                        {
                            label: "Ref. nr.",
                            value: "",
                            text_translation:"ref_no",
                        },
                        {
                            label: "Registration Number",
                            value: "",
                            text_translation:"registration_number",
                        }
                    ]
                },
                {
                    category: "Structural information",
                    text_translation:"structural_information",
                    ad_details: [
                        {
                            label: "Net Weight",
                            value: "",
                            text_translation:"net_weight_structure",
                        },
                        {
                            label: "Lastevne",
                            value: ""
                        },
                        {
                            label: "Total weight",
                            value: "",
                            text_translation:"total_weight_structure",
                        },
                        {
                            label: "Wheelbase",
                            value: "",
                            text_translation:"wheel_base",
                        },
                        {
                            label: "Shaft pressure",
                            value: "",
                            text_translation:"shaft_pressure",
                        },
                        {
                            label: "Bogie",
                            value: ""
                        }
                    ]
                },
                {
                    category: "Engine and Gearbox",
                    text_translation:"engine_and_gearbox",
                    ad_details: [
                        {
                            label: "HK",
                            value: "",
                            text_translation:"hk",
                        },
                        {
                            label: "Type of Gearbox",
                            value: "",
                            text_translation:"type_of_gearbox",
                        },
                        {
                            label: "Euro Type",
                            value: ""
                        },
                        {
                            label: "Tank Number",
                            value: "",
                            text_translation:"tank_number",
                        },
                        {
                            label: "Tank Size",
                            value: "",
                            text_translation:"tank_size",
                        },
                    ]
                },
                {
                    category: "Cabin",
                    text_translation:"cabin",
                    ad_details: [
                        {
                            label: "Cabinet Type",
                            value: "",
                            text_translation:"cabinet_type",
                        },
                        {
                            label: "Equipment Package",
                            value: "",
                            text_translation:"equipment_package",
                        }
                    ]
                },
                // {
                //     category: "Lastrum",
                //     ad_details: [
                //         {
                //             label: "Bund",
                //             value: ""
                //         },
                //         {
                //             label: "Ind.width",
                //             value: ""
                //         },
                //         {
                //             label: "Ind.length",
                //             value: ""
                //         },
                //         {
                //             label: "Ind.height",
                //             value: ""
                //         },
                //         {
                //             label: "Udv.width",
                //             value: ""
                //         },
                //         {
                //             label: "Udv.length",
                //             value: ""
                //         },
                //         {
                //             label: "Udv.height",
                //             value: ""
                //         },
                //         {
                //             label: "Tip",
                //             value: ""
                //         }
                //     ]
                // }
            ],
            bucketUrl: 'https://tachines-s3-dev.s3.ap-southeast-1.amazonaws.com/',
            stateImages: [],
            images: [],
            video_url: '',
            selected: false,
            status:true,
            paid: false,
            condition: "",
            location: "",
            ad_type: "",
            sales_rep_id: ""

        }
        state.payload = payload
    },
}

// actions
export const actions = {
    updateAdvertisement({commit}, advertisement) {
        commit(types.SET_ADVERTISEMENT, advertisement);
    },
    setSearchKeyword({commit}, keyword) {
        commit(types.SET_SEARCH_KEYWORD, keyword);
    },
    setCurrentPaidAds({commit}, ads) {
        commit(types.CURRENT_PAID_ADS, ads);
    },
    clearPayloadAds({commit}) {
        commit(types.CLEAR_ADS_PAYLOAD)
    }
}

