function set_slug(slug_val)
{
	var slug = slug_val.trim().replace(/\s+/g, '-').toLowerCase();

	document.getElementById("website_slug").value = slug;
	document.getElementById("web_slug").value = slug;
}