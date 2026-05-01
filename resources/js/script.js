import { loadStripe } from '@stripe/stripe-js';
window.loadStripe = loadStripe;
import * as luxon from 'luxon';
const { DateTime } = luxon;
window.DateTime = DateTime;


//External Libraries
import "./lib/library"

// Global scripts (used across all pages)
import "./global/global-scripts";
import "./global/sliders";



import './global/video-popup'

//Chat bot 
import "./global/chatbot"

// Layout based scripts 
import "./layouts/header"

//Forms
import "./global/form"

// Animations 
import "./animations/homepage"


// modal 
import "./global/leadership-and-member-modal"
import "./global/dashboard"

// Calender 
import "./global/calender";

// Time Picker 
import "./global/time";

// Service Select Script
import './global/select-service'