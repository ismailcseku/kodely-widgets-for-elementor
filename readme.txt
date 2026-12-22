=== Kodely Widgets for Elementor ===
Contributors: ismailcseku
Tags: elementor, addons, widgets, gallery, team
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.2.10
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Extra Elementor widgets for teams, services, galleries, testimonials, features, pricing, lists, and forms.

== Description ==

Kodely Widgets for Elementor adds content widgets to the Elementor editor. Each widget stores its own text and images, so it works on any theme, including Hello Elementor.

Elementor is a trademark of Elementor Ltd. This plugin is not affiliated with, endorsed by, or sponsored by Elementor Ltd.

Widgets included:

* Team Block
* Testimonial Block
* Service Block
* Image Gallery
* Features Block
* Accordion
* Section Title
* Text Editor
* Text Editor Advanced
* Counter Block
* Working Process Block
* Award Block
* Funfact Counter
* Theme Button
* List
* Animated Layers
* Swiper Carousel Arrow
* Pricing Block
* Pricing Plan
* Contact Form 7
* Blog / News Grid
* Clients Logo
* Circle Text
* Before After Slider

The Contact Form 7 widget displays a form created in the Contact Form 7 plugin. Install and activate Contact Form 7, then choose one of its forms in the widget. This plugin does not send the form itself.

Third-party libraries included with this plugin:

* LightGallery 1.6.10, GPLv3, for the image gallery lightbox.
* Isotope 3.0.6 (https://isotope.metafizzy.co) by Metafizzy, GPLv3, for grid and masonry layouts.
* Swiper 14.5.0, MIT, for carousels.
* Magnific Popup 1.1.0 (http://dimsemenov.com/plugins/magnific-popup/) by Dmitry Semenov, MIT, for the animated-layer video popup.
* jQuery Parallax Scroll 1.0.0 (https://github.com/alumbo/jquery.parallax-scroll) by Illia Alumbo, MIT, for the blog floating layout.
* TwentyTwenty 1.0.0 (https://zurb.com/playground/twentytwenty) by ZURB, MIT, for the before/after image slider. It includes ZURB's jQuery Event Move 2.0.0.

Saved Elementor sections that use these widgets can be copied between sites. **Kodely Widgets → Layout Converter** turns exported Elementor JSON into a layout this plugin can import. Widgets this plugin does not include are replaced or removed.

Enable or disable individual widgets from **Kodely Widgets → Widgets Manager**.

== External services ==

The image gallery lightbox can show a YouTube or Vimeo video when a gallery item uses one of those video addresses.

YouTube: the visitor's browser requests the video thumbnail and player from YouTube when that gallery item is a YouTube video. The video address is sent. No account data from this site is sent.
Service: https://www.youtube.com/
Terms: https://www.youtube.com/t/terms
Privacy: https://policies.google.com/privacy

Vimeo: the visitor's browser requests the video thumbnail and player from Vimeo when that gallery item is a Vimeo video. The video address is sent. No account data from this site is sent.
Service: https://vimeo.com/
Terms: https://vimeo.com/terms
Privacy: https://vimeo.com/privacy

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/kodely-widgets-for-elementor`, or install the zip from Plugins > Add New.
2. Activate Elementor, then activate Kodely Widgets for Elementor.
3. Edit a page with Elementor and open the Kodely Widgets category.

== Frequently Asked Questions ==

= Does this plugin require a theme? =

No. It runs with Elementor on any theme.

= Does the contact form widget work by itself? =

No. Install and activate Contact Form 7, create a form, then select that form in the Contact Form 7 widget.

== Changelog ==

= 1.2.10 =
* Added the Award Block widget.
* Added Team Block skin 32 and Working Process Block skin 5.

= 1.2.9 =
* Added business consulting and psychology counseling icons to the Kodely Icons pack.
* Added title and Read More color options for Features Block skin 14.

= 1.2.8 =
* Updated Blog skin Style1 and Team Block skin 1 stylesheets.

= 1.2.7 =
* Blog skin Style1 uses the same image hover treatment as Style2.

= 1.2.6 =
* Theme color variables are also set on the page body, so they follow the live Elementor Site Settings colors.

= 1.2.5 =
* Base default colors follow Elementor Site Settings (Primary, Text, Secondary, Accent) until changed, so imported template kits keep their colors.
* Lighter and darker color shades are generated from the active colors.
* Theme Button skins keep their shape and hover regardless of stylesheet load order.
* Defined the gradient variables and removed theme-only variables from widget styles.

= 1.2.4 =
* Moved the Working Process Block and Features Block skin color options onto their skin files.
* Added icon color and background options for Service Block skin 8.
* Added an icon color option for Features Block skin 4.

= 1.2.3 =
* Converted Elementor templates keep class settings, so the editor can save them.
* Added a hover background color option for Working Process Block skin 1.
* Added an icon background color option for Features Block skin 1.
* Updated the Blog skin stylesheet.

= 1.2.2 =
* Included Working Process Block skin 4 in the shared stylesheet.
* Theme Button links now use the elementor-button class.
* Swapped Theme Button skin 1 and skin 2. The default layout matches skin 1.
* Skin names in the Theme Button dropdown no longer include the word Theme.

= 1.2.1 =
* Removed Pricing Block skins 2 and 3. Skin 1 remains.
* Removed Pricing Plan skins 2, 3, and 4. The default layout matches skin 1.
* The Theme Button default layout matches skin 1.
* Service Block skin 5 keeps its photo inside the card when the window is resized.
* Isotope grids and carousels recalculate from the column width on resize.
* Added shared carousel arrow and pagination styles for every slider.

= 1.2.0 =
* Added Circle Text and Before After Slider widgets.
* Added Section Title styles and removed unused Section Title options.
* Updated the Working Process Block skins. The default layout matches skin 1.
* Updated the List widget stylesheet.
* Removed unused floating parallax, masonry tiles, and vertical list rules from the blog stylesheet.

= 1.1.0 =
* Added Section Title, Text Editor, Text Editor Advanced, Counter Block, Working Process Block, Funfact Counter, Theme Button, List, Animated Layers, Swiper Carousel Arrow, Pricing Block, Pricing Plan, Contact Form 7, Blog / News Grid, and Clients Logo.
* Carousel arrows from the Swiper Carousel Arrow widget now control the carousel in the same container.
* Icons that depended on fonts this plugin does not include now use the bundled Kodely icons.

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.2.10 =
Adds the Award Block widget, Team Block skin 32, and Working Process Block skin 5.

= 1.2.9 =
Adds consulting and counseling icons, plus Features Block skin 14 text color options.

= 1.2.8 =
Updated Blog skin Style1 and Team Block skin 1 stylesheets.

= 1.2.7 =
Blog skin Style1 image hover matches Style2.

= 1.2.6 =
Widget colors follow the live Elementor Site Settings colors.

= 1.2.5 =
Widget colors follow Elementor Site Settings by default, so template kits keep their colors after import.

= 1.2.4 =
Adds icon color options for Service Block skin 8 and Features Block skin 4.

= 1.2.3 =
Fixes saving converted templates, and adds background color options for Working Process Block and Features Block.

= 1.2.2 =
Updates Working Process Block skin 4 and the Theme Button skins. The default button matches skin 1.

= 1.2.1 =
Updates Pricing Block, Pricing Plan, Theme Button, Service Block skin 5, and carousel layout on resize.

= 1.2.0 =
Adds Circle Text and Before After Slider, and updates Section Title, Working Process Block, List, and blog styles.

= 1.1.0 =
Adds more Elementor widgets, including pricing, blog, clients, and forms.

= 1.0.0 =
First release.
