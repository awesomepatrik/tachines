/**
 * Created by PhpStorm.
 * User: PATRICK
 * Date: 8/22/2021
 * Time: 5:28 PM
 */

function Transform(){

}

Transform.prototype.convertToSlug = function(val)
{
    return val
    .toLowerCase()
    .replace(/ /g,'-')
    .replace(/[^\w-]+/g,'');
}