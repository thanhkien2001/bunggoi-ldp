/* ==========================================================================
   Búng Gội Verdura Estate — Landing Page JS Entry Point
   ========================================================================== */

import { initScrollReveal, initLightbox } from './sections/common';
import { initHeader } from './sections/header';
import { initSectionHero } from './sections/section-hero';
import { initSectionRegister } from './sections/section-register';
import { initSectionRetreat } from './sections/section-retreat';
import { initSectionOverview } from './sections/section-overview';
import { initSectionLocation } from './sections/section-location';
import { initSectionProducts } from './sections/section-products';
import { initSectionMasterplan } from './sections/section-masterplan';
import { initSectionLivingPackages } from './sections/section-living-packages';
import { initSectionAmenities } from './sections/section-amenities';
import { initSectionOperation } from './sections/section-operation';
import { initSectionPolicy } from './sections/section-policy';
import { initSectionDeveloper } from './sections/section-developer';
import { initSectionFooter } from './sections/section-footer';

document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
    initLightbox();
    initHeader();
    initSectionHero();
    initSectionRegister();
    initSectionRetreat();
    initSectionOverview();
    initSectionLocation();
    initSectionProducts();
    initSectionMasterplan();
    initSectionLivingPackages();
    initSectionAmenities();
    initSectionOperation();
    initSectionPolicy();
    initSectionDeveloper();
    initSectionFooter();
});
