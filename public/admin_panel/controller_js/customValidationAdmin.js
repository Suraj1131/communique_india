function capitalizeFirstLetter(string) {
    // capitalize the first letter
    return string.charAt(0).toUpperCase() + string.slice(1);
}


function stripTagsAndNbsp(input) {
    // Replace &nbsp; with spaces and remove HTML tags
    return input.replace(/&nbsp;/g, ' ').replace(/<\/?[^>]+(>|$)/g, "").trim();
}

var EmailRegex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;

$.validator.addMethod("valid_email",function (value, element) {
                 return this.optional(element) || EmailRegex.test(value);
},"Please enter valid email-id.");

// Validator for checking valid Summernote content (no empty or blank entries)
$.validator.addMethod("summernoteRequired", function(value, element) {
    var summernoteContent = $(element).summernote('code')
        .trim(); // Get the content from Summernote

    // Strip tags, replace &nbsp;, and remove extra spaces/newlines
    var strippedContent = stripTagsAndNbsp(summernoteContent).replace(/\s+/g, '');

    // Check if content is empty or meaningless (e.g., just <br> or empty tags)
    var isInvalid = strippedContent.length === 0 || strippedContent === '<br>' ||
        strippedContent === '';

    return !isInvalid; // Return true if valid content exists
}, "This field is required.");

$.validator.addMethod("checkFileType", function(value, element) {
    if (!element.files || !element.files[0]) {
        return true;
    }
    var fileType = element.files[0]['type'];
    var validExtensions = ['image/jpeg', 'image/jpg', 'image/png','image/svg+xml']; // Allowed file extensions
    return validExtensions.includes(fileType.toLowerCase());
}, "Please select a valid image file (jpg, jpeg, png, svg).");

  // Custom validator for slug format (lowercase letters, numbers, and hyphens only)
  $.validator.addMethod("checkSlugFormat", function (value) {
    return /^[a-z0-9-]+$/.test(value);
}, "Slug can only contain lowercase letters, numbers and hyphens.");

// $.validator.addMethod("validUrl", function(value, element) {
//     // Regular expression to match a broader range of valid URLs
//     var urlPattern = /^(https?:\/\/)?((([a-zA-Z0-9\-]+\.)+[a-zA-Z]{2,})|(\[[0-9a-fA-F:]+\]))(:\d+)?(\/[a-zA-Z0-9\-._~:?#\[\]@!$&'()*+,;=]*)?(#\w*)?$/;
//     return this.optional(element) || urlPattern.test(value);
// }, "Please enter a valid URL.");
// $.validator.addMethod("validUrl", function(value, element) {
//     var urlPattern = new RegExp(
//         "^(https?:\\/\\/)?" +                                // optional protocol
//         "((([a-zA-Z0-9\\-]+\\.)+[a-zA-Z]{2,})|" +             // domain name
//         "localhost|" +                                        // OR localhost
//         "\\d{1,3}(\\.\\d{1,3}){3})" +                         // OR IPv4
//         "(\\:\\d+)?(\\/[-a-zA-Z0-9@:%_\\+.~#?&//=]*)?$"       // optional port and path
//     );
//     return this.optional(element) || urlPattern.test(value);
// }, "Please enter a valid URL.");

$.validator.addMethod("validUrl", function(value, element) {
    var urlPattern = /^(https?:\/\/)([a-zA-Z0-9.-]+)(:[0-9]+)?(\/[\w\-./?%&=]*)?$/;
    return this.optional(element) || urlPattern.test(value);
}, "Please enter a valid URL.");



// Custom method to validate YouTube link
$.validator.addMethod("youtubeUrl", function(value, element) {
    // Regular expression to match valid YouTube URLs
    var youtubePattern = /^(https?\:\/\/)?(www\.youtube\.com|youtu\.?be)\/.+$/;
    return this.optional(element) || youtubePattern.test(value);
}, "Please enter a valid YouTube URL.");

// Validator to check for leading/trailing spaces and prevent empty space entries
$.validator.addMethod("noSpace", function(value, element) {
    return $.trim(value).length > 0; // Check if the trimmed value is not empty
}, "This field should not contain spaces.");

jQuery.validator.addMethod("checkFileSize", function(value, element) {
    const maxSize = 4 * 1024 * 1024; // 7 MB
    const file = element.files[0];
    if (!file) return true; // If no file is selected, skip validation
    return file.size <= maxSize;
}, "File size must be less than 4 MB.");


// Custom validator for video file type
$.validator.addMethod("checkvideoType", function(value, element) {
    const file = element.files[0];
    if (!file) return true; // No file selected yet

    // List of valid MIME types for MP4, MOV, and AVI
    const validTypes = ["video/mp4", "video/quicktime", "video/x-msvideo"]; // .mp4, .mov, .avi

    return validTypes.includes(file.type);
}, "Please upload a valid video file (MP4, MOV, AVI).");


// Custom validator for video file size (Max: 50MB)
$.validator.addMethod("checkvideoSize", function(value, element) {
    const file = element.files[0];
    if (!file) return true; // No file selected yet

    const maxSize = 6 * 1024 * 1024; // 6 MB
    return file.size <= maxSize;
}, "Please upload a video smaller than 6 MB.");

$.validator.addMethod("charLength", function(value, element) {
    // Strip HTML tags and spaces for accurate count
    // var strippedContent = value.replace(/<\/?[^>]+(>|$)/g, "").trim();
    // const length = strippedContent.length;
    const length = value.length;
    return length <= 250; // Ensure length is within 300-500
}, "Please enter no more than 250 characters.");

$.validator.addMethod("charLength200", function(value, element) {
    // Strip HTML tags and spaces for accurate count
    // var strippedContent = value.replace(/<\/?[^>]+(>|$)/g, "").trim();
    // const length = strippedContent.length;
    const length = value.length;
    return length <= 200; // Ensure length is within 300-500
}, "Please enter no more than 200 characters.");

$.validator.addMethod("alphanumeric", function (value, element) {
    return this.optional(element) || /^[a-zA-Z0-9]+$/.test(value);
}, "Please enter only alphanumeric characters.");


$.validator.addMethod("checkFileSize", function(value, element) {
    if (!element.files || !element.files[0]) {
        return true; // Skip validation if no file is selected
    }
    const maxSize = 4 * 1024 * 1024; // 4 MB in bytes
    const file = element.files[0];
    return file.size <= maxSize; // Check if file size exceeds the limit
}, "File size must be less than 4 MB.");


$.validator.addMethod("checkbothfileSize", function(value, element) {
    const file = element.files[0];
    if (!file) return true; // No file selected yet

    const maxSize = 6 * 1024 * 1024; // 6 MB
    return file.size <= maxSize;
}, "Please upload a image/video smaller than 6 MB.");

$.validator.addMethod("checkbothfileType", function(value, element) {
    const file = element.files[0];
    if (!file) return true; // No file selected yet

    // List of valid MIME types for MP4, MOV, and AVI
    const validTypes = ["video/mp4", "video/quicktime", "video/x-msvideo","image/jpeg", "image/jpg", "image/png"]; // .mp4, .mov, .avi

    return validTypes.includes(file.type);
}, "Please upload a valid image/video file (jpg, jpeg, png, MP4, MOV, AVI).");