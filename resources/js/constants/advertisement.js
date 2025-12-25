// auth.js
// export const STRIPE_PUBLISHABLE_KEY = 'pk_test_51IfPOyI61HelO1GkdEeAs8gvAPddrgK61kdDfFYYJXNJIf2G1CrU9c6QpvSLAbiJGCf6NETkkCk20qSH5NzQKqrB004UswJohV'
export const STRIPE_PUBLISHABLE_KEY = 'pk_test_51KRvDyAEzjaOyKILxC75Hte3tvNwVQXRe9FigLsUf26gJFuDOIn26JaMlVPNtqg7kUBe8sqQPtiFKEEKKqaWQOdz00aBdtvUgD'

// export const STRIPE_SECRET_KEY = 'sk_test_51IfPOyI61HelO1GkyXtYlwMOxb2EYE1Q1zEhvUOtUtI7x87NEfZ39PLsVTQAH6qiAt9CBqUmB5bxN61mkvF6XtRs003qMWX9X8'
export const STRIPE_SECRET_KEY = 'sk_test_51KRvDyAEzjaOyKILFfRF77bohnJEZzWLdM5kibDN5nts2ebAoCV3hFkLuchXBhPYbGMRUWBJlFpSBV00PzW2PXpx00xmw4zqwH'

export const STRIPE_TAX_RATES = ['txr_1Iigu4I61HelO1GkKrcqmh68']
export const STRIPE_SUCCESS_URL = window.location.origin + "/advertisement/ad-form-list?session_id={CHECKOUT_SESSION_ID}";
export const STRIPE_CANCEL_URL = window.location.origin + "/advertisement/ad-form-list";
export const STRIPE_SUCCESSBOOST_URL = window.location.origin + "/advertisement/boost-form-list?session_id={CHECKOUT_SESSION_ID}";
export const STRIPE_CANCELBOOST_URL = window.location.origin + "/advertisement/boost-form-list";

export const HUBSPOT_API_KEY = '1cabea61-59b6-44ee-93fd-11ccd4d1cc15'
