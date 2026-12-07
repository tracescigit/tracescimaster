<style>
    /* ===== software.module.css -> plain CSS (classes prefixed with sw- so they cannot clash with your theme) ===== */
    .sw-main {
        width: 100%;
        min-height: 90vh;
        min-height: 90dvh;
        background-color: #f5f5f5;
        color: #000000;
        display: flex;
        flex-direction: column;
        padding: 100px 140px 100px 140px;
        box-sizing: border-box;
    }

    .sw-title {
        color: #7a0d7d;
        font-size: 20px;
        font-weight: 600;
        letter-spacing: 1px;
        display: flex;
        flex-direction: row;
        gap: 15px;
        align-items: center;
    }

    .sw-logo1 {
        font-size: 25px;
        font-weight: 700;
    }

    .sw-section {
        margin-top: 20px;
        align-items: stretch;
        justify-content: space-between;
        gap: 50px;
    }

    .sw-contentsection {
        flex: 1;
    }

    .sw-tagline {
        font-size: 22px;
        line-height: 1.5;
    }

    .sw-card {
        display: grid;
        grid-template-columns: 1fr 1.6fr 1fr;
        /* side cards : image card : side cards */
        grid-template-rows: repeat(3, minmax(230px, 1fr));
        /* equal rows, steady height */
        grid-auto-flow: column;
        gap: 20px 30px;
        margin-top: 50px;
    }

    .sw-card1 {
        display: contents;
        /* lets each text card sit directly in the grid */
    }

    .sw-imagecard {
        grid-row: span 3;
        /* image spans all three rows */
        position: relative;
        min-height: 320px;
        border-radius: 10px;
        overflow: hidden;
        background-color: #f5f5f5;
    }

    .sw-image {
        /* next/image "fill" behaviour */
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        /* shows the whole image, nothing is cropped */
    }

    /* layout stays the same on hover: logo above title, centered */
    .sw-eachcard {
        background: #ffffff;
        color: #000000;
        padding: 10px 20px;
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .sw-subtitle {
        font-size: 22px;
        font-weight: 600;
        display: flex;
        flex-direction: column;
        /* logo above the title */
        gap: 12px;
        align-items: center;
    }

    .sw-subtitle>:first-child {
        font-size: 52px;
        /* enlarged logo */
        color: #7a0d7d;
        /* logo color */
        transition: font-size 0.35s ease;
    }

    /* description is hidden until hover, then slides open below the title */
    .sw-subdescription {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        margin-top: 0;
        font-size: 15px;
        line-height: 1.5;
        transition: max-height 0.4s ease, opacity 0.3s ease, margin-top 0.3s ease;
    }

    .sw-eachcard:hover .sw-subtitle>:first-child {
        font-size: 36px;
        /* logo shrinks a little to make room */
    }

    .sw-eachcard:hover .sw-subdescription {
        max-height: 160px;
        opacity: 1;
        margin-top: 10px;
    }

    @media (max-width: 1100px) {
        .sw-main {
            padding: 80px 40px;
        }

        .sw-card {
            grid-template-columns: 1fr;
            grid-template-rows: none;
            grid-auto-flow: row;
        }

        .sw-imagecard {
            grid-row: auto;
            aspect-ratio: 4 / 3;
            min-height: 0;
        }
    }

    /* touch screens and the stacked layout have no hover: always show the description */
    @media (hover: none),
    (max-width: 1100px) {
        .sw-subtitle>:first-child {
            font-size: 36px;
        }

        .sw-subdescription {
            max-height: none;
            opacity: 1;
            margin-top: 10px;
        }
    }
</style>


<div class="sw-main" id="software-development">
    <div class="sw-title">
        <div class="sw-logo1"><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 0 0 1l2.2 3.081a1 1 0 0 0 .815.419h.07a1 1 0 0 1 .708.293l2.675 2.675-2.617 2.654A3.003 3.003 0 0 0 0 13a3 3 0 1 0 5.878-.851l2.654-2.617.968.968-.305.914a1 1 0 0 0 .242 1.023l3.27 3.27a.997.997 0 0 0 1.414 0l1.586-1.586a.997.997 0 0 0 0-1.414l-3.27-3.27a1 1 0 0 0-1.023-.242L10.5 9.5l-.96-.96 2.68-2.643A3.005 3.005 0 0 0 16 3q0-.405-.102-.777l-2.14 2.141L12 4l-.364-1.757L13.777.102a3 3 0 0 0-3.675 3.68L7.462 6.46 4.793 3.793a1 1 0 0 1-.293-.707v-.071a1 1 0 0 0-.419-.814zm9.646 10.646a.5.5 0 0 1 .708 0l2.914 2.915a.5.5 0 0 1-.707.707l-2.915-2.914a.5.5 0 0 1 0-.708M3 11l.471.242.529.026.287.445.445.287.026.529L5 13l-.242.471-.026.529-.445.287-.287.445-.529.026L3 15l-.471-.242L2 14.732l-.287-.445L1.268 14l-.026-.529L1 13l.242-.471.026-.529.445-.287.287-.445.529-.026z"></path>
            </svg></div>
        <div>CUSTOM SOFTWARE BUILT AROUND YOUR BUSINESS</div>
    </div>
    <div class="sw-section">
        <div class="sw-contentsection">
            <div class="sw-tagline">
                We are a custom software development company building SaaS
                platforms, web portals, mobile apps and enterprise solutions that
                streamline operations and help your business grow.
            </div>
        </div>
    </div>

    <div class="sw-card">
        <div class="sw-card1">
            <div class="sw-eachcard">
                <div class="sw-subtitle">
                    <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" role="img" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.2656.168c-.4273 0-.7676.3551-.7676.7773 0 .4222.3513.7676.7735.7676.0268-.0144.062-.004.0918-.0059 3.9749 0 7.3782 2.9452 7.9394 6.879.0567.3861.3859.664.7618.664.4676 0 .8328-.4084.7636-.8809C21.1588 3.6786 17.0963.168 12.3594.168Zm-.3027 3.0566c-1.7538 0-3.5063.6678-4.8399 2.004-1.3747 1.3747-2.0765 3.2193-1.994 5.1347-1.1431.2935-2.2292.8795-3.125 1.7754-2.6723 2.6722-2.6723 7.0184 0 9.6855 1.3335 1.3336 3.0899 2.002 4.8456 2.002 1.7558 0 3.505-.6684 4.8438-2.002.108-.1081.2075-.2266.3105-.3398 1.2563 1.4365 3.094 2.3476 5.1484 2.3476 3.7793 0 6.8477-3.0735 6.8477-6.8476 0-3.1511-2.1943-5.9-5.2012-6.6465.0721-1.8433-.5865-3.7089-1.9922-5.1094-1.336-1.3361-3.0899-2.0039-4.8437-2.0039Zm3.752 3.1074c2.0698 2.0699 2.0698 5.4354 0 7.5-.3038.3038-.3038.7932 0 1.0918.2973.2974.7873.3045 1.0918 0 .8753-.8753 1.4572-1.925 1.7558-3.037 2.2552.628 3.8926 2.7183 3.8926 5.1073 0 2.9246-2.3782 5.3028-5.3027 5.3008-2.9245-.002-5.3027-2.382-5.3027-5.3066 0-.4274-.3461-.7715-.7735-.7715a.7699.7699 0 0 0-.7715.7715c0 1.1482.2877 2.231.7871 3.1836-.1493.2008-.308.39-.4882.5703-2.0699 2.0698-5.4373 2.0698-7.502 0-2.0698-2.0698-2.0698-5.4321 0-7.502 2.0698-2.0698 5.4321-2.0698 7.502 0 .3037.3038.7912.3038 1.0898 0 .2986-.3037.3038-.7931 0-1.0918-1.385-1.385-3.2177-2.0436-5.0352-1.9922-.0206-1.4313.525-2.7996 1.5547-3.8242 1.035-1.0349 2.394-1.5527 3.752-1.5527 1.358 0 2.715.5178 3.75 1.5527zm-3.5566.0508c-.4274 0-.7676.3552-.7676.7774 0 .4388.3555.7675.7988.7675 1.0452 0 1.9038.8494 1.914 1.8946 0 .4222.3513.7675.778.7675s.767-.3551.767-.7773c-.0103-.9216-.3761-1.792-1.0352-2.441-.659-.6492-1.5231-.999-2.455-.9887Z"></path>
                        </svg></div>
                    <div>SaaS Application</div>
                </div>
                <div class="sw-subdescription">
                    We build secure, scalable SaaS platforms with subscription
                    billing, multi-tenant architecture and cloud hosting, so your
                    product can serve more customers without slowing down.
                </div>
            </div>

            <div class="sw-eachcard">
                <div class="sw-subtitle">
                    <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                            <path d="M448.61 225.62c26.87.18 35.57-7.43 38.92-12.37 12.47-16.32-7.06-47.6-52.85-71.33 17.76-33.58 30.11-63.68 36.34-85.3 3.38-11.83 1.09-19 .45-20.25-1.72 10.52-15.85 48.46-48.2 100.05-25-11.22-56.52-20.1-93.77-23.8-8.94-16.94-34.88-63.86-60.48-88.93C252.18 7.14 238.7 1.07 228.18.22h-.05c-13.83-1.55-22.67 5.85-27.4 11-17.2 18.53-24.33 48.87-25 84.07-7.24-12.35-17.17-24.63-28.5-25.93h-.18c-20.66-3.48-38.39 29.22-36 81.29-38.36 1.38-71 5.75-93 11.23-9.9 2.45-16.22 7.27-17.76 9.72 1-.38 22.4-9.22 111.56-9.22 5.22 53 29.75 101.82 26 93.19-9.73 15.4-38.24 62.36-47.31 97.7-5.87 22.88-4.37 37.61.15 47.14 5.57 12.75 16.41 16.72 23.2 18.26 25 5.71 55.38-3.63 86.7-21.14-7.53 12.84-13.9 28.51-9.06 39.34 7.31 19.65 44.49 18.66 88.44-9.45 20.18 32.18 40.07 57.94 55.7 74.12a39.79 39.79 0 0 0 8.75 7.09c5.14 3.21 8.58 3.37 8.58 3.37-8.24-6.75-34-38-62.54-91.78 22.22-16 45.65-38.87 67.47-69.27 122.82 4.6 143.29-24.76 148-31.64 14.67-19.88 3.43-57.44-57.32-93.69zm-77.85 106.22c23.81-37.71 30.34-67.77 29.45-92.33 27.86 17.57 47.18 37.58 49.06 58.83 1.14 12.93-8.1 29.12-78.51 33.5zM216.9 387.69c9.76-6.23 19.53-13.12 29.2-20.49 6.68 13.33 13.6 26.1 20.6 38.19-40.6 21.86-68.84 12.76-49.8-17.7zm215-171.35c-10.29-5.34-21.16-10.34-32.38-15.05a722.459 722.459 0 0 0 22.74-36.9c39.06 24.1 45.9 53.18 9.64 51.95zM279.18 398c-5.51-11.35-11-23.5-16.5-36.44 43.25 1.27 62.42-18.73 63.28-20.41 0 .07-25 15.64-62.53 12.25a718.78 718.78 0 0 0 85.06-84q13.06-15.31 24.93-31.11c-.36-.29-1.54-3-16.51-12-51.7 60.27-102.34 98-132.75 115.92-20.59-11.18-40.84-31.78-55.71-61.49-20-39.92-30-82.39-31.57-116.07 12.3.91 25.27 2.17 38.85 3.88-22.29 36.8-14.39 63-13.47 64.23 0-.07-.95-29.17 20.14-59.57a695.23 695.23 0 0 0 44.67 152.84c.93-.38 1.84.88 18.67-8.25-26.33-74.47-33.76-138.17-34-173.43 20-12.42 48.18-19.8 81.63-17.81 44.57 2.67 86.36 15.25 116.32 30.71q-10.69 15.66-23.33 32.47C365.63 152 339.1 145.84 337.5 146c.11 0 25.9 14.07 41.52 47.22a717.63 717.63 0 0 0-115.34-31.71 646.608 646.608 0 0 0-39.39-6.05c-.07.45-1.81 1.85-2.16 20.33C300 190.28 358.78 215.68 389.36 233c.74 23.55-6.95 51.61-25.41 79.57-24.6 37.31-56.39 67.23-84.77 85.43zm27.4-287c-44.56-1.66-73.58 7.43-94.69 20.67 2-52.3 21.31-76.38 38.21-75.28C267 52.15 305 108.55 306.58 111zm-130.65 3.1c.48 12.11 1.59 24.62 3.21 37.28-14.55-.85-28.74-1.25-42.4-1.26-.08 3.24-.12-51 24.67-49.59h.09c5.76 1.09 10.63 6.88 14.43 13.57zm-28.06 162c20.76 39.7 43.3 60.57 65.25 72.31-46.79 24.76-77.53 20-84.92 4.51-.2-.21-11.13-15.3 19.67-76.81zm210.06 74.8"></path>
                        </svg></div>
                    <div>Web Portal Development</div>
                </div>
                <div class="sw-subdescription">
                    Our custom web portals give customers, partners and employees a
                    single place to share data, manage accounts and collaborate,
                    with fast load times and role-based access.
                </div>
            </div>

            <div class="sw-eachcard">
                <div class="sw-subtitle"><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M22 18V3H2v15H0v2h24v-2zm-8 0h-4v-1h4zm6-3H4V5h16z"></path>
                    </svg>Windows Desktop Application</div>
                <div class="sw-subdescription">
                    We develop fast, reliable Windows applications that fit your
                    workflows, from internal tools to full business systems, with a
                    clean interface that&rsquo;s easy to learn.
                </div>
            </div>
        </div>

        <div class="sw-imagecard">
            <img class="sw-image"
                src="{{ asset('development/software_dev2.webp') }}"
                alt="Custom software development platform architecture"
                loading="lazy" decoding="async">
        </div>

        <div class="sw-card1">
            <div class="sw-eachcard">
                <div class="sw-subtitle">
                    <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                            <path fill="none" stroke-width="2" d="M8,23 L16,23 L16,12 L8,12 L8,23 Z M8,16 L16,16 M12,12 L12,16 M6,6 L6,5 C6,2 7.5,1 10,1 L14,1 C16.5,1 18,2.5 18,5 L18,6 C21,6 23,8 23,11 C23,14 21,16 18,16 M14,6 L6,6 C3,6 1,7.5 1,11 C1,14.5 3,16 6,16"></path>
                        </svg></div>
                    <div>Custom B2B Software</div>
                </div>
                <div class="sw-subdescription">
                    We create tailor-made B2B software that automates manual tasks,
                    connects with your existing tools and gives your teams a clear
                    view of operations.
                </div>
            </div>

            <div class="sw-eachcard">
                <div class="sw-subtitle">
                    <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                            <path fill="none" d="M0 0h24v24H0z"></path>
                            <path d="m21 12-4.37 6.16c-.37.52-.98.84-1.63.84h-3v-6H9v-3H3V7c0-1.1.9-2 2-2h10c.65 0 1.26.31 1.63.84zm-11 3H7v-3H5v3H2v2h3v3h2v-3h3z"></path>
                        </svg></div>
                    <div>White-Label Software</div>
                </div>
                <div class="sw-subdescription">
                    Launch under your own brand with ready-to-deploy, fully
                    customizable software, saving months of development while
                    keeping full control of the look and feel.
                </div>
            </div>

            <div class="sw-eachcard">
                <div class="sw-subtitle">
                    <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3.05 3.05a7 7 0 0 0 0 9.9.5.5 0 0 1-.707.707 8 8 0 0 1 0-11.314.5.5 0 0 1 .707.707m2.122 2.122a4 4 0 0 0 0 5.656.5.5 0 1 1-.708.708 5 5 0 0 1 0-7.072.5.5 0 0 1 .708.708m5.656-.708a.5.5 0 0 1 .708 0 5 5 0 0 1 0 7.072.5.5 0 1 1-.708-.708 4 4 0 0 0 0-5.656.5.5 0 0 1 0-.708m2.122-2.12a.5.5 0 0 1 .707 0 8 8 0 0 1 0 11.313.5.5 0 0 1-.707-.707 7 7 0 0 0 0-9.9.5.5 0 0 1 0-.707zM6 8a2 2 0 1 1 2.5 1.937V15.5a.5.5 0 0 1-1 0V9.937A2 2 0 0 1 6 8"></path>
                        </svg></div>
                    <div>Cross-Platform Mobile App</div>
                </div>
                <div class="sw-subdescription">
                    We build iOS and Android apps from a single codebase, which cuts
                    development cost and time while keeping the experience
                    consistent on every device.
                </div>
            </div>
        </div>
    </div>
</div>