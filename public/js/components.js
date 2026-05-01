$(document).ready(function () {
    /*
    |-----------------------------------
    |  Load CMS Blocks Dynamically
    |-----------------------------------
    */

    // Function to initialize CMS blocks
    function initCmsBlocks(blocks) {
        blocks.forEach(function(block) {
            new CMS_BLOCK(block.name, block.fields);
        });
    }

    // Fetch blocks from API
    $.ajax({
        url: '/cms-blocks/formatted',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            // console.log('CMS blocks loaded:', response);
            initCmsBlocks(response);
        },
        error: function(xhr, status, error) {
            console.error('Error loading CMS blocks:', error);

            // Fallback to static blocks if API fails
            initStaticBlocks();
        }
    });

    // Fallback function with static blocks (keeping the original blocks as fallback)
    function initStaticBlocks() {

        // ... all other blocks remain the same as fallback
    }
});
