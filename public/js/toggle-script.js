/**
 * Public JavaScript for the Custom Toggle Panels Pro plugin with GSAP animations.
 */
jQuery(document).ready(function ($) {
  /**
   * Initialize toggle panels with GSAP animations
   */
  function initTogglePanels() {
    $(".custom-toggle-container").each(function () {
      var container = $(this)
      var isAccordion = container.data("accordion") === true || container.data("accordion") === "true"
      var defaultOpen = container.data("default-open")

      // Set initial state with GSAP
      container.find(".custom-toggle-content").each(function () {
        var content = $(this)
        var contentElements = content.find("p, h1, h2, h3, h4, h5, h6, ul, ol, div")

        // Set initial state for content elements
        gsap.set(contentElements, {
          opacity: 0,
          y: 15,
        })

        // Set initial height to 0
        gsap.set(content, {
          height: 0,
          overflow: "hidden",
          paddingTop: 0,
          paddingBottom: 0,
        })
      })

      // Handle default open states
      if (defaultOpen === "first") {
        var firstItem = container.find(".custom-toggle-item").first()
        openPanel(firstItem, false) // Open without animation on load
      } else if (defaultOpen === "all") {
        container.find(".custom-toggle-item").each(function () {
          openPanel($(this), false) // Open without animation on load
        })
      }

      // Handle click events
      container.find(".custom-toggle-header").on("click", function () {
        var header = $(this)
        var item = header.closest(".custom-toggle-item")
        var content = item.find(".custom-toggle-content")
        var isOpen = content.hasClass("active")

        // Prevent multiple clicks during animation
        if (gsap.isTweening(content[0])) return

        if (isOpen) {
          closePanel(item)
        } else {
          // If accordion mode, close all other items first
          if (isAccordion) {
            container.find(".custom-toggle-item").each(function () {
              var otherItem = $(this)
              if (otherItem[0] !== item[0] && otherItem.find(".custom-toggle-content").hasClass("active")) {
                closePanel(otherItem)
              }
            })
          }

          // Open current item
          openPanel(item, true)
        }
      })
    })
  }

  /**
   * Open a panel with GSAP animation
   */
  function openPanel(item, animate = true) {
    var content = item.find(".custom-toggle-content")
    var icon = item.find(".toggle-icon")
    var header = item.find(".custom-toggle-header")
    var contentElements = content.find("p, h1, h2, h3, h4, h5, h6, ul, ol, div")

    content.addClass("active")
    item.addClass("open")

    if (!animate) {
      // Set final state without animation
      gsap.set(content, {
        height: "auto",
        paddingTop: "20px",
        paddingBottom: 0,
      })
      gsap.set(contentElements, {
        opacity: 1,
        y: 0,
      })
      return
    }

    // Create timeline for smooth coordinated animation
    var tl = gsap.timeline()

    // Header pulse effect
    tl.to(header, {
      scale: 1.02,
      duration: 0.1,
      ease: "power2.out",
    }).to(
      header,
      {
        scale: 1,
        duration: 0.2,
        ease: "power2.out",
      },
      "-=0.05"
    )

    // Subtle icon pulse
    tl.to(
      icon,
      {
        scale: 1.12,
        duration: 0.2,
        ease: "power2.out",
      },
      0
    ).to(
      icon,
      {
        scale: 1,
        duration: 0.2,
        ease: "power2.out",
      },
      "-=0.05"
    )

    // Content panel expansion
    tl.to(
      content,
      {
        height: "auto",
        paddingTop: "20px",
        duration: 0.6,
        ease: "power3.out",
      },
      0.1
    )

    // Simple fade in and up animation for each line of text
    tl.to(
      contentElements,
      {
        opacity: 1,
        y: 0,
        duration: 0.4,
        stagger: {
          amount: 0.4,
          from: "start",
        },
        ease: "power2.out",
      },
      0.3
    )
  }

  /**
   * Close a panel with GSAP animation
   */
  function closePanel(item) {
    var content = item.find(".custom-toggle-content")
    var icon = item.find(".toggle-icon")
    var header = item.find(".custom-toggle-header")
    var contentElements = content.find("p, h1, h2, h3, h4, h5, h6, ul, ol, div")

    // Create timeline for smooth coordinated animation
    var tl = gsap.timeline({
      onComplete: function () {
        content.removeClass("active")
      },
    })

    // Header subtle scale effect
    tl.to(header, {
      scale: 0.98,
      duration: 0.1,
      ease: "power2.out",
    }).to(
      header,
      {
        scale: 1,
        duration: 0.2,
        ease: "power2.out",
      },
      "-=0.05"
    )

    // Subtle icon pulse
    tl.to(
      icon,
      {
        scale: 1.08,
        duration: 0.2,
        ease: "power2.out",
      },
      0
    ).to(
      icon,
      {
        scale: 1,
        duration: 0.2,
        ease: "power2.out",
      },
      "-=0.05"
    )

    // Content fade out with stagger
    tl.to(
      contentElements,
      {
        opacity: 0,
        y: -8,
        duration: 0.25,
        stagger: {
          amount: 0.1,
          from: "end",
        },
        ease: "power2.in",
      },
      0
    )

    // Content panel collapse
    tl.to(
      content,
      {
        height: 0,
        paddingTop: 0,
        paddingBottom: 0,
        duration: 0.5,
        ease: "power3.in",
      },
      0.2
    )
    
    // Remove "open" state on completion
    tl.add(function(){
      item.removeClass("open")
    })
  }

  // Initialize on page load
  initTogglePanels()

  // Reinitialize on AJAX content load (for dynamic content)
  // Using modern MutationObserver instead of deprecated DOMNodeInserted
  if (window.MutationObserver) {
    const observer = new MutationObserver(function (mutations) {
      let shouldReinit = false

      mutations.forEach(function (mutation) {
        if (mutation.type === "childList" && mutation.addedNodes.length > 0) {
          mutation.addedNodes.forEach(function (node) {
            if (node.nodeType === Node.ELEMENT_NODE) {
              if ($(node).find(".custom-toggle-container").length > 0 || $(node).hasClass("custom-toggle-container")) {
                shouldReinit = true
              }
            }
          })
        }
      })

      if (shouldReinit) {
        setTimeout(initTogglePanels, 100)
      }
    })

    // Start observing
    observer.observe(document.body, {
      childList: true,
      subtree: true,
    })
  } else {
    // Fallback for older browsers (though MutationObserver is widely supported)
    $(document).on("DOMNodeInserted", function (e) {
      if ($(e.target).find(".custom-toggle-container").length) {
        setTimeout(initTogglePanels, 100)
      }
    })
  }
})
