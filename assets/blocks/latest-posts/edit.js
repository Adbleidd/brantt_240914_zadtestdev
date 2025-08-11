import { useBlockProps, InspectorControls } from "@wordpress/block-editor";
import { PanelBody, TextControl, SelectControl } from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import { useSelect } from "@wordpress/data";
import { store as coreDataStore } from "@wordpress/core-data";

export default function Edit({ attributes, setAttributes }) {
  const { title, subtitle, buttonText, buttonUrl, order } = attributes;

  // Fetch the last 4 posts using WordPress REST API with featured images
  const recentPosts = useSelect(
    (select) => {
      // Convert uppercase order to lowercase for REST API compatibility
      const apiOrder = order === "ASC" ? "asc" : "desc";

      return select(coreDataStore).getEntityRecords("postType", "post", {
        per_page: 4,
        orderby: "date",
        order: apiOrder,
        status: "publish",
        _embed: true, // Include featured image data
      });
    },
    [order]
  );

  // Get the correct image URLs based on current domain
  const getImageUrl = (imagePath) => {
    const currentOrigin = window.location.origin;
    const currentPath = window.location.pathname;

    // Extract the WordPress installation path
    const wpPath = currentPath.includes("/wp-content/")
      ? currentPath.split("/wp-content/")[0]
      : "";

    return `${currentOrigin}${wpPath}/brantt_240914_zadtestdev/wp-content/themes/codeck/assets/img/${imagePath}`;
  };

  // Get featured image URL from post data
  const getFeaturedImageUrl = (post) => {
    if (
      post._embedded &&
      post._embedded["wp:featuredmedia"] &&
      post._embedded["wp:featuredmedia"][0]
    ) {
      const featuredMedia = post._embedded["wp:featuredmedia"][0];
      // Try to get the medium size first, fallback to full size
      if (featuredMedia.media_details && featuredMedia.media_details.sizes) {
        if (featuredMedia.media_details.sizes.medium) {
          return featuredMedia.media_details.sizes.medium.source_url;
        } else if (featuredMedia.media_details.sizes.thumbnail) {
          return featuredMedia.media_details.sizes.thumbnail.source_url;
        } else if (featuredMedia.source_url) {
          return featuredMedia.source_url;
        }
      }
    }
    return null;
  };

  return (
    <div {...useBlockProps()}>
      <InspectorControls>
        <PanelBody title={__("Block settings", "codeck")}>
          <TextControl
            label={__("Subtitle", "codeck")}
            value={subtitle}
            onChange={(val) => setAttributes({ subtitle: val })}
            help={__("Optional subtitle above the main title", "codeck")}
          />
          <TextControl
            label={__("Title", "codeck")}
            value={title}
            onChange={(val) => setAttributes({ title: val })}
            help={__("Main heading for the latest posts section", "codeck")}
          />
          <TextControl
            label={__("Button text", "codeck")}
            value={buttonText}
            onChange={(val) => setAttributes({ buttonText: val })}
            help={__("Text displayed on the button", "codeck")}
          />
          <TextControl
            label={__("Button URL", "codeck")}
            value={buttonUrl}
            onChange={(val) => setAttributes({ buttonUrl: val })}
            help={__("URL for the button link", "codeck")}
            type="url"
          />
          <SelectControl
            label={__("Posts order", "codeck")}
            value={order}
            options={[
              { label: __("Newest first", "codeck"), value: "DESC" },
              { label: __("Oldest first", "codeck"), value: "ASC" },
            ]}
            onChange={(val) => setAttributes({ order: val })}
            help={__("Choose the order to display posts", "codeck")}
          />
        </PanelBody>
      </InspectorControls>

      <section className="latest-posts-block">
        <div className="latest-posts-block__header">
          <div>
            {subtitle && <p>{subtitle}</p>}
            <h2>{title}</h2>
          </div>
          <a className="latest-posts-button" href={buttonUrl}>
            {buttonText}
            <img src={getImageUrl("link-decor.svg")} alt="" />
          </a>
        </div>
        <div className="latest-posts-block__content">
          {recentPosts && Array.isArray(recentPosts) && recentPosts.length > 0
            ? recentPosts.map((post, index) => {
                const featuredImageUrl = getFeaturedImageUrl(post);

                return (
                  <div key={post.id} className="latest-posts-block__post">
                    <div
                      className={`latest-posts-block__post--thumb latest-posts-block__post--thumb-${index}`}
                    >
                      {featuredImageUrl ? (
                        <img
                          src={featuredImageUrl}
                          alt={post.title.rendered}
                          style={{
                            width: "100%",
                            height: "100%",
                            objectFit: "cover",
                          }}
                        />
                      ) : (
                        <div className="preview-thumbnail">
                          <span>📷 No Image</span>
                        </div>
                      )}
                    </div>
                    <div className="latest-posts-block__post--content">
                      {index === 0 && (
                        <h4>
                          <img src={getImageUrl("star-ico.svg")} alt="" />
                          {__("Featured post", "codeck")}
                        </h4>
                      )}
                      <h3
                        dangerouslySetInnerHTML={{
                          __html: post.title.rendered,
                        }}
                      />
                      <p
                        dangerouslySetInnerHTML={{
                          __html: post.excerpt.rendered,
                        }}
                      />
                      <button>{__("Read More", "codeck")}</button>
                    </div>
                  </div>
                );
              })
            : // Loading state while posts are being fetched
              Array.from({ length: 4 }, (_, index) => (
                <div key={index} className="latest-posts-block__post">
                  <div
                    className={`latest-posts-block__post--thumb latest-posts-block__post--thumb-${index}`}
                  >
                    <div className="preview-thumbnail">
                      <span>📷 Loading...</span>
                    </div>
                  </div>
                  <div className="latest-posts-block__post--content">
                    {index === 0 && (
                      <h4>
                        <img src={getImageUrl("star-ico.svg")} alt="" />
                        {__("Featured post", "codeck")}
                      </h4>
                    )}
                    <h3>{__("Loading post...", "codeck")}</h3>
                    <p>{__("Post content is loading...", "codeck")}</p>
                    <button>{__("Read More", "codeck")}</button>
                  </div>
                </div>
              ))}
        </div>
      </section>
    </div>
  );
}
