// All data the site loads from WordPress goes through this RTK Query API, so every
// page shares one cache: a page fetched once (or preloaded on hover) opens instantly.
import { createApi, fetchBaseQuery } from '@reduxjs/toolkit/query/react';
import { boot, normalise } from '../lib/boot.js';

// How long a page stays cached after nothing shows it (seconds).
export const ROUTE_TTL = 600;
// A cached page older than this is shown at once and quietly refreshed (seconds).
export const ROUTE_FRESH = 120;

export const api = createApi({
  reducerPath: 'api',
  baseQuery: fetchBaseQuery({ baseUrl: boot.api, headers: { Accept: 'application/json' } }),
  keepUnusedDataFor: ROUTE_TTL,
  endpoints: (build) => ({
    // One route = one page: { status, type, data, seo }. The key is the normalised path.
    getRoute: build.query({
      query: (path) => `route?path=${encodeURIComponent(path)}`,
      transformResponse: (json, meta, path) => ({ ...json, path }),
    }),
    search: build.query({
      query: (q) => `search?q=${encodeURIComponent(q)}`,
      transformResponse: (json) => json.results || [],
      keepUnusedDataFor: 300,
    }),
    sendEnquiry: build.mutation({
      query: (body) => ({ url: 'enquiry', method: 'POST', body }),
    }),
  }),
});

export const { useGetRouteQuery, useSendEnquiryMutation } = api;
export { normalise };
