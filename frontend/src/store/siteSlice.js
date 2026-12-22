// Site-wide state: settings from WordPress (brand, menus, contact…) and the enquiry popup.
import { createSlice } from '@reduxjs/toolkit';
import { boot } from '../lib/boot.js';

const siteSlice = createSlice({
  name: 'site',
  initialState: { data: boot.site || {}, enquiry: null }, // enquiry: { course } while the popup is open
  reducers: {
    openEnquiry: (state, action) => { state.enquiry = { course: action.payload || '' }; },
    closeEnquiry: (state) => { state.enquiry = null; },
  },
});

export const { openEnquiry, closeEnquiry } = siteSlice.actions;
export default siteSlice.reducer;
