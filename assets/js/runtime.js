function set_slug(slug_val)
{
	var slug = slug_val.trim().replace(/\s+/g, '-').toLowerCase();

	document.getElementById("cms_slug").value = slug;
	document.getElementById("slug").value = slug;
}